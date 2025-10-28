<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrangeMoneyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

/**
 * Contrôleur pour la gestion des paiements Orange Money Mali
 * Intègre le service OrangeMoneyService pour traiter les paiements
 */
class PaymentController extends Controller
{
    /**
     * Service Orange Money
     */
    protected $orangeMoneyService;

    /**
     * Constructeur du contrôleur
     * Injecte le service Orange Money
     */
    public function __construct(OrangeMoneyService $orangeMoneyService)
    {
        $this->orangeMoneyService = $orangeMoneyService;
    }

    /**
     * Affiche la page de paiement pour une commande
     * 
     * @param Order $order - La commande à payer
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Order $order)
    {
        // Vérifie que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('orders.index')
                ->with('error', 'Accès non autorisé à cette commande');
        }
        
        // Vérifie que la commande est en attente de paiement
        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Cette commande a déjà été traitée');
        }

        // Vérifie que le service Orange Money est configuré
        if (!$this->orangeMoneyService->isConfigured()) {
            Log::error('Orange Money: Service non configuré');
            return redirect()->route('orders.show', $order)
                ->with('error', 'Le service de paiement n\'est pas disponible actuellement');
        }
        
        // Charge les éléments de la commande pour affichage
        $order->load('orderItems');
        
        return view('payments.show', compact('order'));
    }
    
    /**
     * Initialise le paiement via Orange Money Mali
     * 
     * @param Request $request
     * @param Order $order - La commande à payer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function initiate(Request $request, Order $order)
    {
        // Vérifie que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('orders.index')
                ->with('error', 'Accès non autorisé à cette commande');
        }
        
        // Vérifie que la commande est en attente de paiement
        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Cette commande a déjà été traitée');
        }

        // Validation du numéro de téléphone Orange Money Mali
        $request->validate([
            'phone_number' => [
                'required',
                'regex:/^(\+223|223)?[0-9]{8}$/', // Format malien: +223XXXXXXXX ou 223XXXXXXXX ou XXXXXXXX
                'min:8',
                'max:12'
            ]
        ], [
            'phone_number.required' => 'Le numéro de téléphone Orange Money est requis',
            'phone_number.regex' => 'Le numéro doit être un numéro malien valide (ex: +22370123456 ou 70123456)',
            'phone_number.min' => 'Le numéro de téléphone doit contenir au moins 8 chiffres',
            'phone_number.max' => 'Le numéro de téléphone ne peut pas dépasser 12 caractères'
        ]);
        
        try {
            // Normalise le numéro de téléphone au format international
            $phoneNumber = $this->normalizePhoneNumber($request->phone_number);
            
            // Prépare les données de paiement
            // Note: reference doit être alphanumérique uniquement, max 25 caractères
            $reference = 'SM' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . substr(time(), -8);
            
            $paymentData = [
                'order_id' => $order->id,
                'amount' => $this->orangeMoneyService->formatAmount($order->total_price), // Convertit en centimes
                'phone_number' => $phoneNumber,
                'reference' => $reference, // Ex: SM00000412345678 (16 caractères, alphanumérique)
                'description' => 'Achat musique Supreme Music Pro - Commande #' . $order->id
            ];

            Log::info('Orange Money: Initiation du paiement', [
                'order_id' => $order->id,
                'amount' => $order->total_price,
                'phone_number' => substr($phoneNumber, 0, -4) . '****' // Masque les 4 derniers chiffres pour les logs
            ]);

            // Initie le paiement via le service Orange Money
            $response = $this->orangeMoneyService->initiatePayment($paymentData);
            
            if ($response['success']) {
                // Met à jour la commande avec les informations de transaction WebPay
                $order->updateOrangeMoneyData([
                    'phone' => $phoneNumber,
                    'reference' => $paymentData['reference'],
                    'pay_token' => $response['pay_token'],
                    'notif_token' => $response['notif_token'],
                    'status' => 'INITIATED',
                    'response' => $response['raw_response']
                ]);

                $order->update([
                    'payment_method' => 'orange_money',
                    'status' => 'processing' // Change le statut en traitement
                ]);

                // Log du succès
                Log::info('Orange Money: Paiement WebPay initié avec succès', [
                    'order_id' => $order->id,
                    'pay_token' => $response['pay_token'],
                    'payment_url' => $response['payment_url']
                ]);

                // Redirige vers la page de paiement Orange Money
                if (!empty($response['payment_url'])) {
                    return redirect($response['payment_url']);
                } else {
                    // Fallback vers la page de confirmation avec instructions
                    return redirect()->route('payments.confirm', $order)
                        ->with('success', 'Paiement initié avec succès!')
                        ->with('payment_info', [
                            'pay_token' => $response['pay_token'],
                            'phone_number' => $phoneNumber,
                            'amount' => $order->total_price,
                            'instructions' => 'Vous allez recevoir une notification sur votre téléphone. Suivez les instructions pour confirmer le paiement.'
                        ]);
                }
            } else {
                // Gère les erreurs de l'API Orange Money avec détails complets
                Log::error('Orange Money: Échec de l\'initiation du paiement WebPay', [
                    'order_id' => $order->id,
                    'error' => $response['error'],
                    'error_code' => $response['error_code'] ?? null,
                    'raw_response' => $response['raw_response'] ?? null
                ]);

                // Construire un message d'erreur détaillé et explicite
                $errorMessage = 'Erreur lors de l\'initiation du paiement: ' . $response['error'];
                
                // Ajouter le code d'erreur si disponible
                if (isset($response['error_code'])) {
                    $errorMessage .= ' (Code: ' . $response['error_code'] . ')';
                }
                
                // Ajouter la description détaillée si disponible dans la réponse brute
                if (isset($response['raw_response']['description'])) {
                    $errorMessage .= ' - ' . $response['raw_response']['description'];
                }
                
                // Message spécifique pour l'erreur localhost
                if (isset($response['raw_response']['description']) && 
                    stripos($response['raw_response']['description'], 'localhost') !== false) {
                    $errorMessage .= ' | 💡 Solution: Pour tester en local, utilisez ngrok (https://ngrok.com) pour exposer votre serveur avec une URL publique.';
                }

                return redirect()->back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }
                
        } catch (Exception $e) {
            // Log l'erreur complète
            Log::error('Orange Money: Exception lors de l\'initiation du paiement', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Redirection avec message d'erreur générique
            return redirect()->back()
                ->withInput()
                ->with('error', 'Une erreur technique est survenue. Veuillez réessayer ou contacter le support.');
        }
    }
    
    /**
     * Page de confirmation après initiation du paiement
     * 
     * @param Order $order - La commande en cours de paiement
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function confirm(Order $order)
    {
        // Vérifie que l'utilisateur est bien le propriétaire de la commande
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('orders.index')
                ->with('error', 'Accès non autorisé à cette commande');
        }

        // Vérifie que la commande a bien une transaction en cours
        if (empty($order->transaction_id)) {
            return redirect()->route('payments.show', $order)
                ->with('error', 'Aucune transaction en cours pour cette commande');
        }
        
        return view('payments.confirm', compact('order'));
    }

    /**
     * Callback après paiement (retour depuis Orange Money)
     * 
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function callback(Request $request)
    {
        try {
            // Récupère les paramètres de retour selon l'API WebPay
            $payToken = $request->get('pay_token');
            $status = $request->get('status');
            $orderId = $request->get('order_id');

            Log::info('Orange Money: Callback WebPay reçu', [
                'pay_token' => $payToken,
                'status' => $status,
                'order_id' => $orderId,
                'all_params' => $request->all()
            ]);

            // Vérifie que nous avons les paramètres nécessaires
            if (!$payToken) {
                Log::warning('Orange Money: Callback WebPay incomplet', $request->all());
                return redirect()->route('orders.index')
                    ->with('error', 'Informations de paiement incomplètes');
            }

            // Recherche la commande par pay_token
            $order = Order::where('orange_money_pay_token', $payToken)->first();

            if (!$order) {
                Log::error('Orange Money: Commande non trouvée pour le callback WebPay', [
                    'pay_token' => $payToken,
                    'order_id' => $orderId
                ]);
                return redirect()->route('orders.index')
                    ->with('error', 'Commande non trouvée');
            }

            // Vérifie le statut auprès d'Orange Money pour sécurité
            $statusCheck = $this->orangeMoneyService->checkTransactionStatus(
                $order->id, 
                $this->orangeMoneyService->formatAmount($order->total_price),
                $payToken
            );
            
            if ($statusCheck['success']) {
                $this->updateOrderStatus($order, $statusCheck['status']);
                
                if ($this->orangeMoneyService->isSuccessStatus($statusCheck['status'])) {
                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Paiement confirmé avec succès! Vos achats sont maintenant disponibles.');
                } else {
                    return redirect()->route('orders.show', $order)
                        ->with('error', 'Le paiement n\'a pas pu être confirmé. Statut: ' . $statusCheck['status']);
                }
            } else {
                // En cas d'échec de vérification, utilise le statut du callback
                if ($this->orangeMoneyService->isSuccessStatus($status)) {
                    $this->updateOrderStatus($order, 'SUCCESS');
                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Paiement confirmé avec succès!');
                } else {
                    $this->updateOrderStatus($order, 'FAILED');
                    return redirect()->route('orders.show', $order)
                        ->with('error', 'Le paiement a échoué ou a été annulé');
                }
            }

        } catch (Exception $e) {
            Log::error('Orange Money: Erreur lors du traitement du callback WebPay', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return redirect()->route('orders.index')
                ->with('error', 'Erreur lors du traitement du retour de paiement');
        }
    }
    
    /**
     * Webhook pour recevoir les notifications de paiement d'Orange Money WebPay
     * Cette route est accessible publiquement et sécurisée par notif_token
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function webhook(Request $request)
    {
        try {
            // Récupère le payload selon le format WebPay
            $payload = $request->all();
            
            Log::info('Orange Money: Webhook WebPay reçu', [
                'payload' => $payload
            ]);

            // Récupère les informations de notification WebPay
            $status = $payload['status'] ?? null;
            $notifToken = $payload['notif_token'] ?? null;
            $txnId = $payload['txnid'] ?? null;
            
            if (!$notifToken) {
                Log::error('Orange Money: Webhook WebPay sans notif_token', $payload);
                return response()->json(['error' => 'Notif token manquant'], 400);
            }
            
            // Recherche la commande associée par notif_token
            $order = Order::where('orange_money_notif_token', $notifToken)->first();
            
            if (!$order) {
                Log::error('Orange Money: Commande non trouvée pour webhook WebPay', [
                    'notif_token' => $notifToken,
                    'txnid' => $txnId
                ]);
                return response()->json(['error' => 'Commande non trouvée'], 404);
            }

            // Valide la notification avec le notif_token stocké
            if (!$this->orangeMoneyService->validateWebhookNotification($payload, $order->orange_money_notif_token)) {
                Log::warning('Orange Money: Notification WebPay invalide', [
                    'order_id' => $order->id,
                    'received_token' => $notifToken
                ]);
                return response()->json(['error' => 'Notification invalide'], 401);
            }
            
            // Met à jour le statut de la commande et stocke le txnid
            $this->updateOrderStatus($order, $status);
            
            // Stocke le txnid si fourni
            if ($txnId) {
                $order->update(['transaction_id' => $txnId]);
            }
            
            Log::info('Orange Money: Webhook WebPay traité avec succès', [
                'order_id' => $order->id,
                'status' => $status,
                'txnid' => $txnId
            ]);
            
            return response()->json(['success' => true, 'message' => 'Webhook traité']);
            
        } catch (Exception $e) {
            Log::error('Orange Money: Erreur de traitement webhook WebPay', [
                'error' => $e->getMessage(),
                'payload' => $request->all()
            ]);
            
            return response()->json(['error' => 'Erreur interne'], 500);
        }
    }

    /**
     * Vérifie manuellement le statut d'un paiement WebPay (pour l'admin ou debug)
     * 
     * @param Order $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkStatus(Order $order)
    {
        try {
            // Vérifie l'autorisation (propriétaire ou admin)
            if ($order->user_id !== Auth::id() && !Auth::user()->is_admin) {
                return response()->json(['error' => 'Non autorisé'], 403);
            }

            if (empty($order->orange_money_pay_token)) {
                return response()->json(['error' => 'Aucun token de paiement associé'], 400);
            }

            // Vérifie le statut auprès d'Orange Money WebPay
            $result = $this->orangeMoneyService->checkTransactionStatus(
                $order->id,
                $this->orangeMoneyService->formatAmount($order->total_price),
                $order->orange_money_pay_token
            );
            
            if ($result['success']) {
                // Met à jour le statut si nécessaire
                $this->updateOrderStatus($order, $result['status']);
                
                return response()->json([
                    'success' => true,
                    'status' => $result['status'],
                    'order_status' => $order->fresh()->status,
                    'txnid' => $result['txnid'],
                    'pay_token' => $order->orange_money_pay_token
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ]);
            }

        } catch (Exception $e) {
            Log::error('Orange Money: Erreur lors de la vérification du statut WebPay', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur technique'], 500);
        }
    }
    
    /**
     * Met à jour le statut d'une commande selon la réponse Orange Money WebPay
     * 
     * @param Order $order
     * @param string $orangeMoneyStatus
     * @return void
     */
    private function updateOrderStatus(Order $order, $orangeMoneyStatus)
    {
        // Mapping des statuts Orange Money WebPay vers les statuts de commande
        $statusMapping = [
            'SUCCESS' => 'paid',
            'FAILED' => 'failed',
            'EXPIRED' => 'failed',
            'PENDING' => 'processing',
            'INITIATED' => 'processing'
        ];
        
        $newStatus = $statusMapping[strtoupper($orangeMoneyStatus)] ?? 'failed';
        
        // Ne met à jour que si le statut change
        if ($order->status !== $newStatus) {
            DB::transaction(function () use ($order, $newStatus, $orangeMoneyStatus) {
                $order->update(['status' => $newStatus]);
                
                // Met à jour aussi le statut Orange Money
                $order->updateOrangeMoneyData([
                    'status' => $orangeMoneyStatus
                ]);
                
                // Si le paiement est confirmé, traite les achats
                if ($newStatus === 'paid') {
                    $this->processPurchases($order);
                }
                
                Log::info('Orange Money: Statut de commande WebPay mis à jour', [
                    'order_id' => $order->id,
                    'old_status' => $order->getOriginal('status'),
                    'new_status' => $newStatus,
                    'orange_money_status' => $orangeMoneyStatus
                ]);
            });
        }
    }
    
    /**
     * Traite les achats d'une commande confirmée
     * Ajoute les contenus achetés aux bibliothèques de l'utilisateur
     * 
     * @param Order $order - La commande payée
     * @return void
     */
    private function processPurchases(Order $order)
    {
        try {
            $user = $order->user;
            $processedItems = [];
            
            // Traite chaque élément de la commande
            foreach ($order->orderItems as $item) {
                if ($item->item_type === 'App\Models\Song') {
                    // Pour une chanson, on pourrait l'ajouter à une playlist "Mes Achats"
                    $song = $item->item;
                    if ($song) {
                        $processedItems[] = [
                            'type' => 'song',
                            'title' => $song->title,
                            'artist' => $song->artist
                        ];
                    }
                } elseif ($item->item_type === 'App\Models\Album') {
                    // Pour un album, traite toutes ses chansons
                    $album = $item->item;
                    if ($album) {
                        $processedItems[] = [
                            'type' => 'album',
                            'title' => $album->title,
                            'artist' => $album->artist,
                            'songs_count' => $album->songs()->count()
                        ];
                    }
                }
            }
            
            Log::info('Orange Money: Achats traités avec succès', [
                'order_id' => $order->id,
                'user_id' => $user->id,
                'items' => $processedItems
            ]);
            
        } catch (Exception $e) {
            Log::error('Orange Money: Erreur lors du traitement des achats', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Normalise un numéro de téléphone malien au format international
     * 
     * @param string $phoneNumber
     * @return string
     */
    private function normalizePhoneNumber($phoneNumber)
    {
        // Supprime tous les espaces et caractères non numériques sauf le +
        $phoneNumber = preg_replace('/[^\d+]/', '', $phoneNumber);
        
        // Si le numéro commence par +223, on le garde tel quel
        if (strpos($phoneNumber, '+223') === 0) {
            return $phoneNumber;
        }
        
        // Si le numéro commence par 223, on ajoute le +
        if (strpos($phoneNumber, '223') === 0) {
            return '+' . $phoneNumber;
        }
        
        // Si le numéro fait 8 chiffres, on ajoute +223
        if (strlen($phoneNumber) === 8) {
            return '+223' . $phoneNumber;
        }
        
        // Sinon, on retourne tel quel (cas d'erreur géré par la validation)
        return $phoneNumber;
    }
}

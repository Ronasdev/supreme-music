<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Exception;

/**
 * Service pour l'intégration Orange Money Mali WebPay
 * Utilise l'API officielle Orange Money WebPay selon la documentation
 */
class OrangeMoneyService
{
    /**
     * Configuration Orange Money
     */
    private $clientId;
    private $clientSecret;
    private $baseUrl;
    private $merchantKey;
    private $environment;
    private $accessToken;

    /**
     * Constructeur du service Orange Money
     */
    public function __construct()
    {
        $this->clientId = Config::get('services.orange_money.client_id');
        $this->clientSecret = Config::get('services.orange_money.client_secret');
        $this->baseUrl = Config::get('services.orange_money.base_url');
        $this->merchantKey = Config::get('services.orange_money.merchant_key');
        $this->environment = Config::get('services.orange_money.environment');
    }

    /**
     * Obtient un token d'accès OAuth2 depuis l'API Orange Money
     * Utilise l'endpoint officiel /oauth/v3/token
     * 
     * @return string|null Token d'accès ou null en cas d'erreur
     * @throws Exception
     */
    public function getAccessToken()
    {
        try {
            // Prépare les credentials en base64 pour l'authentification Basic
            $credentials = base64_encode($this->clientId . ':' . $this->clientSecret);
            
            // Effectue la requête d'authentification OAuth2 sur l'endpoint officiel
            $response = Http::asForm()->withHeaders([
                'Authorization' => 'Basic ' . $credentials,
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/oauth/v3/token', [
                'grant_type' => 'client_credentials'
            ]);

            // Vérifie si la requête a réussi
            if ($response->successful()) {
                $data = $response->json();
                $this->accessToken = $data['access_token'];
                
                Log::info('Orange Money: Token d\'accès obtenu avec succès', [
                    'expires_in' => $data['expires_in'] ?? 'unknown'
                ]);
                return $this->accessToken;
            }

            // Log l'erreur si la requête échoue
            Log::error('Orange Money: Échec de l\'obtention du token', [
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new Exception('Impossible d\'obtenir le token d\'accès Orange Money');

        } catch (Exception $e) {
            Log::error('Orange Money: Erreur lors de l\'obtention du token', [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Initie un paiement Orange Money WebPay
     * Utilise l'endpoint officiel /orange-money-webpay/dev/v1/webpayment
     * 
     * @param array $paymentData Données du paiement
     * @return array Réponse de l'API Orange Money
     * @throws Exception
     */
    public function initiatePayment(array $paymentData)
    {
        try {
            // Obtient le token d'accès OAuth2
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Impossible d\'obtenir le token d\'accès Orange Money',
                    'error_code' => 'AUTH_FAILED'
                ];
            }

            // Prépare les données de la requête selon l'API WebPay
            // IMPORTANT: L'API est sensible à la casse (case-sensitive)
            $requestData = [
                'merchant_key' => $this->merchantKey,
                'currency' => $this->environment === 'production' ? 'XOF' : 'OUV',
                'order_id' => (string) $paymentData['order_id'], // Converti en string pour l'API
                'amount' => (int) $paymentData['amount'], // Déjà formaté en centimes, s'assure que c'est un entier
                'return_url' => Config::get('services.orange_money.callback_url'),
                'cancel_url' => Config::get('services.orange_money.callback_url') . '?status=cancelled',
                'notif_url' => Config::get('services.orange_money.webhook_url'),
                'lang' => 'fr',
                'reference' => $paymentData['reference'] ?? 'Supreme Music Pro'
            ];

            Log::info('Orange Money: Initiation du paiement WebPay', [
                'endpoint' => $this->getWebPayEndpoint(),
                'request_data' => $requestData, // Log complet de toutes les données envoyées
                'merchant_key_value' => $this->merchantKey,
                'merchant_key_type' => gettype($this->merchantKey)
            ]);

            // Effectue la requête à l'API WebPay
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ])->post($this->getWebPayEndpoint(), $requestData);

            $responseData = $response->json();

            Log::info('Orange Money: Réponse WebPay reçue', [
                'status_code' => $response->status(),
                'response' => $responseData
            ]);

            if ($response->successful() && isset($responseData['pay_token'])) {
                return [
                    'success' => true,
                    'pay_token' => $responseData['pay_token'],
                    'notif_token' => $responseData['notif_token'],
                    'payment_url' => $responseData['payment_url'] ?? null,
                    'raw_response' => $responseData
                ];
            } else {
                $errorMessage = $responseData['message'] ?? $responseData['error'] ?? 'Erreur inconnue lors de l\'initiation du paiement';
                $errorCode = $responseData['code'] ?? $responseData['error_code'] ?? 'UNKNOWN_ERROR';

                Log::error('Orange Money: Échec de l\'initiation WebPay', [
                    'status_code' => $response->status(),
                    'error' => $errorMessage,
                    'error_code' => $errorCode,
                    'response' => $responseData
                ]);

                return [
                    'success' => false,
                    'error' => $errorMessage,
                    'error_code' => $errorCode,
                    'raw_response' => $responseData
                ];
            }

        } catch (Exception $e) {
            Log::error('Orange Money: Exception lors de l\'initiation WebPay', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Erreur technique lors de l\'initiation du paiement: ' . $e->getMessage(),
                'error_code' => 'TECHNICAL_ERROR'
            ];
        }
    }

    /**
     * Vérifie le statut d'une transaction WebPay
     * Utilise l'endpoint officiel /orange-money-webpay/dev/v1/transactionstatus
     * 
     * @param string $orderId ID de la commande
     * @param int $amount Montant de la transaction
     * @param string $payToken Token de paiement
     * @return array Statut de la transaction
     * @throws Exception
     */
    public function checkTransactionStatus($orderId, $amount, $payToken)
    {
        try {
            // Obtient le token d'accès OAuth2
            $accessToken = $this->getAccessToken();
            if (!$accessToken) {
                return [
                    'success' => false,
                    'error' => 'Impossible d\'obtenir le token d\'accès Orange Money'
                ];
            }

            // Prépare les données pour la vérification du statut WebPay
            $requestData = [
                'order_id' => (string) $orderId, // Converti en string pour l'API
                'amount' => (int) $amount, // S'assure que c'est un entier
                'pay_token' => $payToken
            ];

            Log::info('Orange Money: Vérification du statut WebPay', [
                'endpoint' => $this->getTransactionStatusEndpoint(),
                'order_id' => $orderId,
                'pay_token' => $payToken
            ]);

            // Effectue la requête de vérification du statut
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ])->post($this->getTransactionStatusEndpoint(), $requestData);

            $responseData = $response->json();

            Log::info('Orange Money: Réponse statut WebPay reçue', [
                'status_code' => $response->status(),
                'response' => $responseData
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $responseData['status'] ?? 'UNKNOWN',
                    'txnid' => $responseData['txnid'] ?? null,
                    'raw_response' => $responseData
                ];
            } else {
                $errorMessage = $responseData['message'] ?? $responseData['error'] ?? 'Erreur lors de la vérification du statut';

                Log::error('Orange Money: Échec de la vérification du statut WebPay', [
                    'status_code' => $response->status(),
                    'error' => $errorMessage,
                    'response' => $responseData
                ]);

                return [
                    'success' => false,
                    'error' => $errorMessage,
                    'raw_response' => $responseData
                ];
            }

        } catch (Exception $e) {
            Log::error('Orange Money: Exception lors de la vérification du statut WebPay', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Erreur technique lors de la vérification: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Valide une notification webhook WebPay avec le notif_token
     * Vérifie le notif_token selon la documentation officielle
     * 
     * @param array $payload Données du webhook
     * @param string $expectedNotifToken Token de notification attendu
     * @return bool True si la notification est valide
     */
    public function validateWebhookNotification(array $payload, $expectedNotifToken)
    {
        try {
            $receivedNotifToken = $payload['notif_token'] ?? null;
            
            if (empty($receivedNotifToken) || empty($expectedNotifToken)) {
                Log::warning('Orange Money: Tokens de notification manquants pour validation WebPay', [
                    'has_received_token' => !empty($receivedNotifToken),
                    'has_expected_token' => !empty($expectedNotifToken)
                ]);
                return false;
            }

            $isValid = hash_equals($expectedNotifToken, $receivedNotifToken);
            
            Log::info('Orange Money: Validation notification WebPay', [
                'is_valid' => $isValid,
                'received_token_length' => strlen($receivedNotifToken),
                'expected_token_length' => strlen($expectedNotifToken)
            ]);

            return $isValid;

        } catch (Exception $e) {
            Log::error('Orange Money: Erreur lors de la validation de notification WebPay', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Vérifie si un statut Orange Money WebPay indique un succès
     * 
     * @param string $status Statut Orange Money
     * @return bool True si le paiement est réussi
     */
    public function isSuccessStatus($status)
    {
        $successStatuses = ['SUCCESS', 'SUCCESSFUL', 'COMPLETED', 'PAID'];
        return in_array(strtoupper($status), $successStatuses);
    }

    /**
     * Vérifie si un statut Orange Money WebPay indique un échec
     * 
     * @param string $status Statut Orange Money
     * @return bool True si le paiement a échoué
     */
    public function isFailedStatus($status)
    {
        $failedStatuses = ['FAILED', 'CANCELLED', 'EXPIRED', 'REJECTED'];
        return in_array(strtoupper($status), $failedStatuses);
    }

    /**
     * Vérifie si un statut Orange Money WebPay indique un traitement en cours
     * 
     * @param string $status Statut Orange Money
     * @return bool True si le paiement est en cours
     */
    public function isPendingStatus($status)
    {
        $pendingStatuses = ['PENDING', 'INITIATED', 'PROCESSING'];
        return in_array(strtoupper($status), $pendingStatuses);
    }

    /**
     * Obtient l'endpoint WebPay selon l'environnement
     * 
     * @return string
     */
    private function getWebPayEndpoint()
    {
        if ($this->environment === 'production') {
            return $this->baseUrl . '/orange-money-webpay/ml/v1/webpayment';
        } else {
            return $this->baseUrl . '/orange-money-webpay/dev/v1/webpayment';
        }
    }

    /**
     * Obtient l'endpoint de vérification du statut selon l'environnement
     * 
     * @return string
     */
    private function getTransactionStatusEndpoint()
    {
        if ($this->environment === 'production') {
            return $this->baseUrl . '/orange-money-webpay/ml/v1/transactionstatus';
        } else {
            return $this->baseUrl . '/orange-money-webpay/dev/v1/transactionstatus';
        }
    }

    /**
     * Formate un montant pour Orange Money WebPay (en centimes)
     * 
     * @param float $amount Montant en unité principale (XOF)
     * @return int Montant en centimes
     */
    public function formatAmount($amount)
    {
        return (int) round($amount * 100);
    }

    /**
     * Déformate un montant depuis Orange Money WebPay (depuis centimes)
     * 
     * @param int $amount Montant en centimes
     * @return float Montant en unité principale (XOF)
     */
    public function unformatAmount($amount)
    {
        return $amount / 100;
    }

    /**
     * Obtient la devise selon l'environnement
     * 
     * @return string Code devise (OUV pour sandbox, XOF pour production)
     */
    public function getCurrency()
    {
        return $this->environment === 'production' ? 'XOF' : 'OUV';
    }

    /**
     * Vérifie si le service est configuré correctement
     * 
     * @return bool True si la configuration est valide
     */
    public function isConfigured()
    {
        return !empty($this->clientId) && 
               !empty($this->clientSecret) && 
               !empty($this->baseUrl) && 
               !empty($this->merchantKey);
    }

    /**
     * Obtient les informations de configuration (pour debug)
     * 
     * @return array Configuration masquée
     */
    public function getConfigInfo()
    {
        return [
            'client_id' => $this->clientId ? substr($this->clientId, 0, 8) . '...' : null,
            'client_secret' => $this->clientSecret ? '***' : null,
            'base_url' => $this->baseUrl,
            'merchant_key' => $this->merchantKey ? substr($this->merchantKey, 0, 8) . '...' : null,
            'environment' => $this->environment,
            'currency' => $this->getCurrency(),
            'is_configured' => $this->isConfigured()
        ];
    }

    /**
     * Obtient les statuts possibles selon la documentation Orange Money WebPay
     * 
     * @return array Liste des statuts possibles
     */
    public function getPossibleStatuses()
    {
        return [
            'INITIATED' => 'En attente de saisie utilisateur',
            'PENDING' => 'Transaction en cours côté Orange Money',
            'EXPIRED' => 'Token expiré (délai de 10 minutes dépassé)',
            'SUCCESS' => 'Paiement réussi',
            'FAILED' => 'Paiement échoué'
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    /**
     * Attributs assignables en masse
     *
     * @var array
     */
    protected $fillable = [
        'status',
        'total_price',
        'payment_method',
        'user_id',
        'transaction_id', // Ajout du champ pour stocker l'ID de transaction d'Orange Money
        'orange_money_phone', // Numéro de téléphone Orange Money utilisé
        'orange_money_reference', // Référence Orange Money
        'orange_money_pay_token', // Token de paiement Orange Money WebPay
        'orange_money_notif_token', // Token de notification Orange Money WebPay
        'orange_money_status', // Statut Orange Money
        'orange_money_response', // Réponse complète d'Orange Money
        'last_status_check', // Date de dernière vérification du statut
    ];

    /**
     * Attributs à caster
     *
     * @var array<string, string>
     */
    protected $casts = [
        'orange_money_response' => 'array', // Cast automatique JSON vers array
        'last_status_check' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec les éléments de commande (order items)
     * Une commande peut contenir plusieurs éléments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    /**
     * Relation avec l'utilisateur qui a passé la commande
     * Une commande appartient à un seul utilisateur
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Récupère tous les albums de cette commande
     * Cette méthode filtre les orderItems pour ne récupérer que les albums
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function albums()
    {
        // Récupère les items de type 'album'
        return $this->orderItems()->where('item_type', 'album')->get()->map(function($item) {
            return Album::find($item->item_id);
        });
    }
    
    /**
     * Récupère toutes les chansons de cette commande
     * Cette méthode filtre les orderItems pour ne récupérer que les chansons
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function songs()
    {
        // Récupère les items de type 'song'
        return $this->orderItems()->where('item_type', 'song')->get()->map(function($item) {
            return Song::find($item->item_id);
        });
    }

    /**
     * Vérifie si la commande utilise Orange Money comme méthode de paiement
     *
     * @return bool
     */
    public function isOrangeMoneyPayment()
    {
        return $this->payment_method === 'orange_money';
    }

    /**
     * Obtient le numéro Orange Money masqué pour affichage
     *
     * @return string|null
     */
    public function getMaskedOrangeMoneyPhone()
    {
        if (empty($this->orange_money_phone)) {
            return null;
        }

        // Masque le numéro en gardant les 4 premiers et 2 derniers chiffres
        $phone = $this->orange_money_phone;
        if (strlen($phone) > 6) {
            return substr($phone, 0, 4) . str_repeat('*', strlen($phone) - 6) . substr($phone, -2);
        }

        return $phone;
    }

    /**
     * Vérifie si le paiement Orange Money est en attente
     *
     * @return bool
     */
    public function isOrangeMoneyPending()
    {
        return $this->isOrangeMoneyPayment() && 
               in_array($this->status, ['pending', 'processing']) &&
               !empty($this->transaction_id);
    }

    /**
     * Vérifie si le paiement Orange Money est confirmé
     *
     * @return bool
     */
    public function isOrangeMoneyConfirmed()
    {
        return $this->isOrangeMoneyPayment() && $this->status === 'paid';
    }

    /**
     * Vérifie si le paiement Orange Money a échoué
     *
     * @return bool
     */
    public function isOrangeMoneyFailed()
    {
        return $this->isOrangeMoneyPayment() && $this->status === 'failed';
    }

    /**
     * Obtient le temps écoulé depuis la dernière vérification du statut
     *
     * @return int Nombre de minutes écoulées
     */
    public function getMinutesSinceLastStatusCheck()
    {
        if (!$this->last_status_check) {
            return PHP_INT_MAX; // Très grand nombre si jamais vérifié
        }

        return $this->last_status_check->diffInMinutes(now());
    }

    /**
     * Vérifie si une vérification du statut est nécessaire
     * (plus de 5 minutes depuis la dernière vérification pour les paiements en attente)
     *
     * @return bool
     */
    public function needsStatusCheck()
    {
        return $this->isOrangeMoneyPending() && 
               $this->getMinutesSinceLastStatusCheck() > 5;
    }

    /**
     * Met à jour les informations Orange Money
     *
     * @param array $orangeMoneyData
     * @return bool
     */
    public function updateOrangeMoneyData(array $orangeMoneyData)
    {
        $updateData = [];

        if (isset($orangeMoneyData['phone'])) {
            $updateData['orange_money_phone'] = $orangeMoneyData['phone'];
        }

        if (isset($orangeMoneyData['reference'])) {
            $updateData['orange_money_reference'] = $orangeMoneyData['reference'];
        }

        if (isset($orangeMoneyData['pay_token'])) {
            $updateData['orange_money_pay_token'] = $orangeMoneyData['pay_token'];
        }

        if (isset($orangeMoneyData['notif_token'])) {
            $updateData['orange_money_notif_token'] = $orangeMoneyData['notif_token'];
        }

        if (isset($orangeMoneyData['status'])) {
            $updateData['orange_money_status'] = $orangeMoneyData['status'];
        }

        if (isset($orangeMoneyData['response'])) {
            $updateData['orange_money_response'] = $orangeMoneyData['response'];
        }

        $updateData['last_status_check'] = now();

        return $this->update($updateData);
    }

    /**
     * Scope pour filtrer les commandes Orange Money
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrangeMoney($query)
    {
        return $query->where('payment_method', 'orange_money');
    }

    /**
     * Scope pour filtrer les commandes Orange Money en attente
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrangeMoneyPending($query)
    {
        return $query->orangeMoney()
                    ->whereIn('status', ['pending', 'processing'])
                    ->whereNotNull('transaction_id');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ajoute des champs spécifiques à Orange Money Mali dans la table orders
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Champ pour stocker le numéro de téléphone Orange Money utilisé
            $table->string('orange_money_phone')->nullable()->after('transaction_id');
            
            // Champ pour stocker la référence Orange Money
            $table->string('orange_money_reference')->nullable()->after('orange_money_phone');
            
            // Champ pour stocker le pay_token Orange Money WebPay
            $table->string('orange_money_pay_token')->nullable()->after('orange_money_reference');
            
            // Champ pour stocker le notif_token Orange Money WebPay
            $table->string('orange_money_notif_token')->nullable()->after('orange_money_pay_token');
            
            // Champ pour stocker le statut Orange Money (différent du statut de commande)
            $table->string('orange_money_status')->nullable()->after('orange_money_notif_token');
            
            // Champ pour stocker la réponse complète d'Orange Money (JSON)
            $table->json('orange_money_response')->nullable()->after('orange_money_status');
            
            // Champ pour stocker la date de dernière vérification du statut
            $table->timestamp('last_status_check')->nullable()->after('orange_money_response');
            
            // Index sur transaction_id pour optimiser les recherches
            $table->index('transaction_id');
            
            // Index sur orange_money_phone pour les recherches par téléphone
            $table->index('orange_money_phone');
            
            // Index sur pay_token pour les recherches rapides
            $table->index('orange_money_pay_token');
        });
    }

    /**
     * Reverse the migrations.
     * Supprime les champs Orange Money de la table orders
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Supprime les index
            $table->dropIndex(['transaction_id']);
            $table->dropIndex(['orange_money_phone']);
            $table->dropIndex(['orange_money_pay_token']);
            
            // Supprime les colonnes
            $table->dropColumn([
                'orange_money_phone',
                'orange_money_reference',
                'orange_money_pay_token',
                'orange_money_notif_token',
                'orange_money_status',
                'orange_money_response',
                'last_status_check'
            ]);
        });
    }
};

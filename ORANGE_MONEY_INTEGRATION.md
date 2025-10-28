# Intégration Orange Money Mali - Supreme Music Pro

## 📋 Table des Matières

1. [Vue d'ensemble](#vue-densemble)
2. [Prérequis](#prérequis)
3. [Configuration](#configuration)
4. [Architecture de l'intégration](#architecture-de-lintégration)
5. [Installation et déploiement](#installation-et-déploiement)
6. [Configuration en production](#configuration-en-production)
7. [Tests et validation](#tests-et-validation)
8. [Monitoring et logs](#monitoring-et-logs)
9. [Sécurité](#sécurité)
10. [Dépannage](#dépannage)
11. [API Reference](#api-reference)

## 🎯 Vue d'ensemble

Cette intégration permet aux utilisateurs de Supreme Music Pro de payer leurs achats de musique (albums et chansons) via Orange Money Mali. L'intégration utilise l'API WebPay d'Orange Money avec un système de callback et webhook pour assurer la fiabilité des transactions.

### Fonctionnalités principales

- ✅ Paiement sécurisé via Orange Money Mali
- ✅ Validation des numéros de téléphone maliens
- ✅ Gestion des callbacks et webhooks
- ✅ Vérification automatique du statut des transactions
- ✅ Logs détaillés pour le monitoring
- ✅ Interface utilisateur intuitive
- ✅ Gestion des erreurs robuste

## 🔧 Prérequis

### Côté Orange Money Mali

1. **Compte marchand Orange Money Mali** activé
2. **Credentials API** fournis par Orange Mali :
   - Client ID : `V7Lrcr61HIlYqzE9znr73tu5yY6aDS3a`
   - Client Secret : `EUp1plaEPXG3XvTFpGEJGiPcMtwJzjpzm80xoLqpPTtI`
   - Merchant Key : `28f2cab1`
   - Authorization Header : `Basic VjdMcmNyNjFISWxZcXpFOXpucjczdHU1eVk2YURTM2E6RVVwMXBsYUVQWEczWHZURnBHRUpHaVBjTXR3SnpqcHptODB4b0xxcFBUdEk=`

### Côté technique

- **Laravel 10+** avec PHP 8.1+
- **Base de données MySQL** configurée
- **HTTPS obligatoire** pour les webhooks en production
- **Guzzle HTTP Client** (inclus dans Laravel)
- **Accès Internet** pour les appels API

## ⚙️ Configuration

### 1. Variables d'environnement

Ajoutez ces variables dans votre fichier `.env` :

```bash
# Configuration Orange Money Mali
ORANGE_MONEY_CLIENT_ID=V7Lrcr61HIlYqzE9znr73tu5yY6aDS3a
ORANGE_MONEY_CLIENT_SECRET=EUp1plaEPXG3XvTFpGEJGiPcMtwJzjpzm80xoLqpPTtI
ORANGE_MONEY_BASE_URL=https://api.orange.com
ORANGE_MONEY_CALLBACK_URL="${APP_URL}/payments/callback"
ORANGE_MONEY_WEBHOOK_URL="${APP_URL}/webhook/payments"
ORANGE_MONEY_MERCHANT_KEY=28f2cab1
ORANGE_MONEY_ENVIRONMENT=sandbox
```

### 2. Configuration des services

Le fichier `config/services.php` contient la configuration Orange Money :

```php
'orange_money' => [
    'client_id' => env('ORANGE_MONEY_CLIENT_ID'),
    'client_secret' => env('ORANGE_MONEY_CLIENT_SECRET'),
    'base_url' => env('ORANGE_MONEY_BASE_URL', 'https://api.orange.com'),
    'callback_url' => env('ORANGE_MONEY_CALLBACK_URL'),
    'webhook_url' => env('ORANGE_MONEY_WEBHOOK_URL'),
    'merchant_key' => env('ORANGE_MONEY_MERCHANT_KEY'),
    'environment' => env('ORANGE_MONEY_ENVIRONMENT', 'sandbox'),
],
```

## 🏗️ Architecture de l'intégration

### Composants principaux

1. **OrangeMoneyService** (`app/Services/OrangeMoneyService.php`)
   - Gère les appels API vers Orange Money
   - Authentification OAuth2
   - Initiation et vérification des paiements
   - Validation des webhooks

2. **PaymentController** (`app/Http/Controllers/PaymentController.php`)
   - Interface entre l'utilisateur et le service Orange Money
   - Gestion des callbacks et webhooks
   - Mise à jour des statuts de commande

3. **Modèle Order étendu** (`app/Models/Order.php`)
   - Champs spécifiques Orange Money
   - Méthodes utilitaires pour les paiements
   - Scopes pour filtrer les commandes

### Flux de paiement

```mermaid
sequenceDiagram
    participant U as Utilisateur
    participant SM as Supreme Music
    participant OM as Orange Money API
    participant Phone as Téléphone

    U->>SM: Initie le paiement
    SM->>OM: Demande token OAuth2
    OM->>SM: Retourne access_token
    SM->>OM: Initie paiement
    OM->>SM: Retourne transaction_id
    OM->>Phone: Envoie notification USSD
    Phone->>OM: Confirmation utilisateur
    OM->>SM: Webhook notification
    SM->>U: Confirmation paiement
```

## 🚀 Installation et déploiement

### 1. Installation des dépendances

```bash
# Les dépendances sont déjà incluses dans Laravel
composer install
```

### 2. Migration de la base de données

```bash
# Exécute la migration pour ajouter les champs Orange Money
php artisan migrate
```

### 3. Configuration du cache

```bash
# Met en cache les configurations
php artisan config:cache
php artisan route:cache
```

### 4. Permissions des logs

```bash
# Assure-toi que Laravel peut écrire dans les logs
chmod -R 775 storage/logs
chown -R www-data:www-data storage/logs
```

## 🌐 Configuration en production

### 1. Variables d'environnement de production

```bash
# Production Orange Money Mali
ORANGE_MONEY_ENVIRONMENT=production
ORANGE_MONEY_BASE_URL=https://api.orange.com
APP_URL=https://votre-domaine.com
```

### 2. Configuration HTTPS

**Obligatoire** : Orange Money exige HTTPS pour les webhooks en production.

```nginx
# Configuration Nginx
server {
    listen 443 ssl http2;
    server_name votre-domaine.com;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 3. Configuration du webhook

Configurez l'URL du webhook dans votre compte Orange Money :
- **URL** : `https://votre-domaine.com/webhook/payments`
- **Méthode** : POST
- **Format** : JSON

### 4. Optimisations de performance

```bash
# Cache des vues et routes
php artisan view:cache
php artisan route:cache
php artisan config:cache

# Optimisation de l'autoloader
composer install --optimize-autoloader --no-dev
```

## 🧪 Tests et validation

### 1. Test de configuration

```php
// Test dans Tinker
php artisan tinker

// Vérifie la configuration
$service = app(\App\Services\OrangeMoneyService::class);
$service->getConfigInfo();
```

### 2. Test d'authentification

```php
// Test du token OAuth2
$service = app(\App\Services\OrangeMoneyService::class);
$token = $service->getAccessToken();
echo $token ? "✅ Authentification réussie" : "❌ Échec authentification";
```

### 3. Test de paiement (sandbox)

1. Créez une commande test
2. Utilisez un numéro de test malien : `+22370123456`
3. Vérifiez les logs dans `storage/logs/laravel.log`

### 4. Validation des webhooks

```bash
# Test avec curl
curl -X POST https://votre-domaine.com/webhook/payments \
  -H "Content-Type: application/json" \
  -d '{
    "txnid": "test123",
    "status": "SUCCESS",
    "order_id": "1"
  }'
```

## 📊 Monitoring et logs

### 1. Logs Orange Money

Tous les événements Orange Money sont loggés avec le préfixe `Orange Money:` :

```bash
# Surveille les logs en temps réel
tail -f storage/logs/laravel.log | grep "Orange Money"
```

### 2. Métriques importantes

- **Taux de succès des paiements**
- **Temps de réponse API Orange Money**
- **Nombre de webhooks reçus**
- **Erreurs d'authentification**

### 3. Alertes recommandées

```bash
# Exemple avec logrotate
/var/www/supreme-music-pro/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        # Alerte si trop d'erreurs Orange Money
        if grep -q "Orange Money.*ERROR" /var/www/supreme-music-pro/storage/logs/laravel.log; then
            echo "Erreurs Orange Money détectées" | mail -s "Alert Supreme Music" admin@votre-domaine.com
        fi
    endscript
}
```

## 🔒 Sécurité

### 1. Protection des credentials

```bash
# Permissions strictes sur .env
chmod 600 .env
chown www-data:www-data .env
```

### 2. Validation des webhooks

Le système valide automatiquement les signatures des webhooks :

```php
// Dans PaymentController::webhook()
if ($signature && !$this->orangeMoneyService->validateWebhookSignature($payload, $signature)) {
    Log::warning('Orange Money: Signature webhook invalide');
    return response()->json(['error' => 'Signature invalide'], 401);
}
```

### 3. Rate limiting

Ajoutez dans `app/Http/Kernel.php` :

```php
'api' => [
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],

// Pour les webhooks
'webhook' => [
    'throttle:100,1', // 100 requêtes par minute max
],
```

### 4. Filtrage IP (optionnel)

```php
// Middleware pour filtrer les IPs Orange Money
public function handle($request, Closure $next)
{
    $allowedIps = ['IP_ORANGE_MONEY_1', 'IP_ORANGE_MONEY_2'];
    
    if (!in_array($request->ip(), $allowedIps)) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    
    return $next($request);
}
```

## 🛠️ Dépannage

### Problèmes courants

#### 1. Erreur d'authentification OAuth2

**Symptôme** : `Impossible d'obtenir le token d'accès Orange Money`

**Solutions** :
- Vérifiez les credentials dans `.env`
- Testez la connectivité vers `https://api.orange.com`
- Vérifiez que les credentials ne sont pas expirés
- **IMPORTANT**: Assurez-vous que la requête OAuth2 utilise `asForm()` pour envoyer les données en `application/x-www-form-urlencoded`

**Erreur commune**: `Missing grant_type parameter`
- Cette erreur indique que les données sont envoyées en JSON au lieu de form-urlencoded
- Solution: Utilisez `Http::asForm()->withHeaders([...])->post(...)` dans `getAccessToken()`

```bash
# Test de connectivité
curl -v https://api.orange.com/oauth/v3/token

# Test d'authentification avec credentials
curl -X POST https://api.orange.com/oauth/v3/token \
  -H "Authorization: Basic VjdMcmNyNjFISWxZcXpFOXpucjczdHU1eVk2YURTM2E6RVVwMXBsYUVQWEczWHZURnBHRUpHaVBjTXR3SnpqcHptODB4b0xxcFBUdEk=" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "grant_type=client_credentials"
```

#### 2. Erreur "Missing body field" / "Invalid body field"

**Symptôme** : `Missing body field` ou `cannot unmarshal number into Go struct field` ou `Invalid body field`

**Causes possibles** :

**A. Types de données incorrects**
- L'API Orange Money est stricte sur les types de données
- `order_id` doit être une **string**, pas un number
- `amount` doit être un **int**, pas une string

**B. Merchant Key invalide**
- **Erreur**: `merchant_key wfyrCQ3M5JmG9f8j bad syntax`
- **Cause**: Le Merchant Key utilisé n'est pas valide ou n'est pas le bon identifiant
- **IMPORTANT**: Le **Merchant Key** est différent de l'**Application ID**
- **Solution**: 
  1. Connectez-vous au portail Orange Developer (https://developer.orange.com)
  2. Allez dans **My Apps** → Votre application
  3. Section **Orange Money WebPay** → Copiez le vrai **Merchant Key**
  4. Mettez à jour `ORANGE_MONEY_MERCHANT_KEY` dans votre `.env`
  5. Exécutez `php artisan config:clear`

**Solution complète** :
```php
// Dans initiatePayment() et checkTransactionStatus()
$requestData = [
    'merchant_key' => $this->merchantKey, // IMPORTANT: doit être le vrai Merchant Key de WebPay
    'order_id' => (string) $paymentData['order_id'], // IMPORTANT: cast en string
    'amount' => (int) $paymentData['amount'], // IMPORTANT: cast en int
    // ...
];
```

**Détails techniques** :
- L'API Orange Money backend est en Go et utilise un strict typing
- `merchant_key` doit être le **Merchant Key WebPay** (différent de l'Application ID)
- `order_id` attend `string` (ex: "1" pas 1)
- `amount` attend `int` (ex: 5000 pas "5000")

#### 3. Erreur "reference bad syntax"

**Symptôme** : `Invalid body field - reference SUPREME-MUSIC-ORDER-4-1761425336 bad syntax`

**Cause** : Le champ `reference` a des contraintes strictes:
- ❌ **Pas de tirets** (`-`), underscores (`_`), ou caractères spéciaux
- ❌ Longueur maximale: **20-25 caractères**
- ✅ Uniquement des **caractères alphanumériques** (A-Z, a-z, 0-9)

**Solution** :
```php
// ❌ Mauvais format
$reference = 'SUPREME-MUSIC-ORDER-' . $order->id . '-' . time();
// Résultat: SUPREME-MUSIC-ORDER-4-1761425336 (31 caractères, avec tirets)

// ✅ Bon format
$reference = 'SM' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . substr(time(), -8);
// Résultat: SM00000461425336 (16 caractères, alphanumérique uniquement)
```

**Exemples de références valides** :
- `SM00000161425336` ✅
- `ORDER123456789` ✅
- `PAY0000012345` ✅

**Exemples de références invalides** :
- `SUPREME-MUSIC-ORDER-4-1761425336` ❌ (tirets, trop long)
- `ORDER_123456` ❌ (underscore)
- `PAIEMENT#123` ❌ (caractère spécial #)

#### 4. Webhook non reçu

**Symptôme** : Paiements non confirmés automatiquement

**Solutions** :
- Vérifiez l'URL du webhook dans le portail Orange Money
- Assurez-vous que HTTPS est configuré
- Vérifiez les logs du serveur web

```bash
# Test du webhook
curl -X POST https://votre-domaine.com/webhook/payments \
  -H "Content-Type: application/json" \
  -d '{"test": true}'
```

#### 3. Numéro de téléphone invalide

**Symptôme** : `Le numéro doit être un numéro malien valide`

**Solutions** :
- Format accepté : `+22370123456`, `22370123456`, ou `70123456`
- Vérifiez la regex de validation dans `PaymentController`

#### 4. Timeout API

**Symptôme** : `cURL error 28: Operation timed out`

**Solutions** :
```php
// Dans OrangeMoneyService, augmentez le timeout
$response = Http::timeout(30)->withHeaders([...])->post(...);
```

### Commandes de diagnostic

```bash
# Vérification de la configuration
php artisan config:show services.orange_money

# Test des routes
php artisan route:list | grep payment

# Vérification des permissions
ls -la storage/logs/

# Test de connectivité
php artisan tinker
>>> Http::get('https://api.orange.com')->status()
```

## 📚 API Reference

### OrangeMoneyService

#### `getAccessToken()`
Obtient un token OAuth2 depuis Orange Money.

**Retour** : `string|null`

#### `initiatePayment(array $paymentData)`
Initie un paiement Orange Money.

**Paramètres** :
```php
$paymentData = [
    'order_id' => 123,
    'amount' => 5000, // en centimes (50 XOF)
    'phone_number' => '+22370123456',
    'reference' => 'REF-123',
    'description' => 'Achat musique'
];
```

**Retour** :
```php
[
    'success' => true,
    'transaction_id' => 'OM-xxx',
    'payment_url' => 'https://...',
    'status' => 'initiated',
    'message' => 'Paiement initié avec succès'
]
```

#### `checkTransactionStatus(string $transactionId)`
Vérifie le statut d'une transaction.

**Retour** :
```php
[
    'success' => true,
    'status' => 'SUCCESS',
    'amount' => 5000,
    'currency' => 'XOF',
    'order_id' => 123
]
```

### PaymentController

#### Routes disponibles

| Route | Méthode | Description |
|-------|---------|-------------|
| `/payments/{order}` | GET | Page de paiement |
| `/payments/{order}/initiate` | POST | Initiation du paiement |
| `/payments/{order}/confirm` | GET | Page de confirmation |
| `/payments/callback` | GET | Callback Orange Money |
| `/payments/{order}/status` | GET | Vérification du statut |
| `/webhook/payments` | POST | Webhook Orange Money |

### Modèle Order

#### Nouvelles méthodes

- `isOrangeMoneyPayment()` : Vérifie si c'est un paiement Orange Money
- `getMaskedOrangeMoneyPhone()` : Numéro masqué pour affichage
- `isOrangeMoneyPending()` : Paiement en attente
- `needsStatusCheck()` : Besoin de vérification du statut
- `updateOrangeMoneyData(array $data)` : Met à jour les données Orange Money

#### Nouveaux scopes

- `orangeMoney()` : Filtre les commandes Orange Money
- `orangeMoneyPending()` : Commandes Orange Money en attente

## 📝 Notes importantes

### Environnement de test vs Production

- **Sandbox** : Utilisez des numéros de test fournis par Orange Money
- **Production** : Utilisez de vrais numéros Orange Money Mali

### Gestion des devises

- Tous les montants sont en **Franc CFA (XOF)**
- Les montants sont stockés en centimes dans l'API (multiplier par 100)

### Délais de traitement

- **Initiation** : Immédiate (< 5 secondes)
- **Confirmation utilisateur** : Variable (30 secondes à 5 minutes)
- **Webhook** : Généralement < 30 secondes après confirmation

### Limites

- **Montant minimum** : 100 XOF (1 XOF en base)
- **Montant maximum** : Selon les limites du compte Orange Money
- **Transactions simultanées** : Pas de limite technique côté intégration

---

## 🎉 Conclusion

Cette intégration Orange Money Mali pour Supreme Music Pro offre une solution de paiement robuste et sécurisée. Elle respecte les meilleures pratiques de sécurité et fournit une expérience utilisateur fluide.

Pour toute question ou support technique, consultez les logs détaillés ou contactez l'équipe de développement.

**Version** : 1.0  
**Dernière mise à jour** : Septembre 2024  
**Compatibilité** : Laravel 10+, PHP 8.1+

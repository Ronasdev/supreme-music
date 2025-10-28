# Guide: Tester Orange Money avec ngrok

## 🚨 Problème

L'API Orange Money WebPay **refuse les URLs localhost** pour les callbacks. Vous obtenez cette erreur:

```
Invalid body field - return_url http://localhost/payments/callback localhost and 127.0.0.1 are not allowed
```

## ✅ Solution: Utiliser ngrok

ngrok crée un tunnel sécurisé qui expose votre serveur local avec une URL publique.

---

## 📦 Installation de ngrok

### 🍎 macOS

#### Option 1: Avec Homebrew (Recommandé)

```bash
brew install ngrok
```

#### Option 2: Téléchargement manuel

1. Allez sur https://ngrok.com/download
2. Téléchargez la version pour macOS
3. Décompressez le fichier
4. Déplacez `ngrok` dans `/usr/local/bin`

```bash
cd ~/Downloads
unzip ngrok-v3-stable-darwin-amd64.zip
sudo mv ngrok /usr/local/bin/
```

---

### 🪟 Windows

#### Option 1: Avec Chocolatey (Recommandé)

```powershell
choco install ngrok
```

#### Option 2: Téléchargement manuel

1. Allez sur https://ngrok.com/download
2. Téléchargez la version pour Windows (64-bit)
3. Décompressez le fichier ZIP
4. Placez `ngrok.exe` dans un dossier de votre choix (ex: `C:\ngrok`)
5. Ajoutez ce dossier au PATH Windows:
   - Clic droit sur "Ce PC" → Propriétés
   - Paramètres système avancés → Variables d'environnement
   - Dans "Variables système", sélectionnez "Path" → Modifier
   - Ajouter → `C:\ngrok` → OK

**Alternative simple**: Exécutez `ngrok.exe` directement depuis le dossier où il est décompressé.

```cmd
cd C:\Users\VotreNom\Downloads
ngrok.exe http 80
```

---

### 🐧 Linux (Ubuntu/Debian)

#### Option 1: Avec snap (Recommandé)

```bash
sudo snap install ngrok
```

#### Option 2: Téléchargement manuel

```bash
# Télécharger ngrok
cd ~
wget https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-amd64.tgz

# Décompresser
tar xvzf ngrok-v3-stable-linux-amd64.tgz

# Déplacer vers /usr/local/bin
sudo mv ngrok /usr/local/bin/

# Rendre exécutable
sudo chmod +x /usr/local/bin/ngrok

# Vérifier l'installation
ngrok version
```

#### Pour Linux (Fedora/CentOS/RHEL)

```bash
# Télécharger ngrok
cd ~
wget https://bin.equinox.io/c/bNyj1mQVY4c/ngrok-v3-stable-linux-amd64.tgz

# Décompresser et installer
tar xvzf ngrok-v3-stable-linux-amd64.tgz
sudo mv ngrok /usr/local/bin/
sudo chmod +x /usr/local/bin/ngrok
```

---

## 🔑 Configuration de ngrok

### 1. Créer un compte gratuit

1. Allez sur https://dashboard.ngrok.com/signup
2. Créez un compte (gratuit)
3. Copiez votre **authtoken**

### 2. Configurer l'authtoken

#### macOS / Linux

```bash
ngrok config add-authtoken VOTRE_TOKEN_ICI
```

#### Windows (CMD)

```cmd
ngrok config add-authtoken VOTRE_TOKEN_ICI
```

#### Windows (PowerShell)

```powershell
ngrok config add-authtoken VOTRE_TOKEN_ICI
```

---

## 🚀 Démarrer ngrok

### 🍎 macOS / 🐧 Linux

#### Si vous utilisez XAMPP (port 80)

```bash
ngrok http 80
```

#### Si vous utilisez le serveur intégré PHP (port 8000)

```bash
ngrok http 8000
```

#### Si vous utilisez Apache/Nginx (port 443 avec HTTPS)

```bash
ngrok http 443
```

---

### 🪟 Windows

#### Si vous utilisez XAMPP (port 80)

**CMD**:
```cmd
ngrok http 80
```

**PowerShell**:
```powershell
ngrok http 80
```

#### Si vous utilisez le serveur intégré PHP (port 8000)

**CMD**:
```cmd
ngrok http 8000
```

**PowerShell**:
```powershell
ngrok http 8000
```

#### Si vous n'avez pas ajouté ngrok au PATH

**CMD**:
```cmd
cd C:\ngrok
ngrok.exe http 80
```

**PowerShell**:
```powershell
cd C:\ngrok
.\ngrok.exe http 80
```

### Résultat

ngrok affichera quelque chose comme:

```
Session Status                online
Account                       your@email.com (Plan: Free)
Version                       3.x.x
Region                        United States (us)
Latency                       45ms
Web Interface                 http://127.0.0.1:4040
Forwarding                    https://abc123.ngrok.io -> http://localhost:80

Connections                   ttl     opn     rt1     rt5     p50     p90
                             0       0       0.00    0.00    0.00    0.00
```

**Notez l'URL publique**: `https://abc123.ngrok.io`

---

## ⚙️ Configuration de votre application

### 1. Mettre à jour le fichier `.env`

Remplacez:

```bash
APP_URL=http://localhost
```

Par votre URL ngrok:

```bash
APP_URL=https://abc123.ngrok.io
```

### 2. Vider le cache de configuration

#### 🍎 macOS / 🐧 Linux

```bash
php artisan config:clear
```

#### 🪟 Windows

**Si PHP est dans le PATH**:
```cmd
php artisan config:clear
```

**Si vous utilisez XAMPP** (chemin complet):

**CMD**:
```cmd
C:\xampp\php\php.exe artisan config:clear
```

**PowerShell**:
```powershell
C:\xampp\php\php.exe artisan config:clear
```

### 3. Accéder à votre application

Ouvrez votre navigateur et allez sur:
```
https://abc123.ngrok.io
```

**Note**: N'utilisez plus `http://localhost` ou `http://127.0.0.1` pendant que vous testez avec ngrok.

---

## 🧪 Tester le paiement Orange Money

1. **Accédez à votre site** via l'URL ngrok: `https://abc123.ngrok.io`
2. **Ajoutez un produit** au panier
3. **Procédez au paiement** avec Orange Money
4. **Entrez un numéro** de test (ex: `00000001`)
5. **Cliquez sur "Procéder au paiement"**

✅ Le paiement devrait maintenant s'initier correctement!

Les URLs seront maintenant:
- `return_url`: `https://abc123.ngrok.io/payments/callback`
- `cancel_url`: `https://abc123.ngrok.io/payments/callback?status=cancelled`
- `notif_url`: `https://abc123.ngrok.io/webhook/payments`

---

## 📊 Monitorer les requêtes

ngrok fournit une interface web pour voir toutes les requêtes:

```
http://127.0.0.1:4040
```

Vous pourrez y voir:
- Toutes les requêtes HTTP entrantes
- Les webhooks d'Orange Money
- Les callbacks de paiement

---

## ⚠️ Limitations du plan gratuit ngrok

- **URL change à chaque redémarrage**: L'URL `abc123.ngrok.io` change quand vous redémarrez ngrok
- **Limite de connexions**: 40 connexions/minute
- **Session limitée**: 2 heures max par session

### Solution: Plan payant ou alternatives

**Plan payant ngrok**:
- URL fixe personnalisée
- Pas de limite de temps
- À partir de $8/mois

**Alternatives gratuites**:
- **localtunnel**: `npm install -g localtunnel`
- **serveo**: Sans installation

---

## 🔧 Dépannage

### Problème: "Session expired"

Redémarrez ngrok:
```bash
ngrok http 80
```

Puis mettez à jour `APP_URL` dans `.env` avec la nouvelle URL.

### Problème: "ERR_NGROK_6024"

Vous avez atteint la limite de sessions. Options:
1. Attendez quelques minutes
2. Upgradez vers un plan payant
3. Utilisez une alternative (localtunnel, serveo)

### Problème: Les webhooks ne fonctionnent pas

Vérifiez que:
1. ngrok est toujours actif
2. Votre serveur XAMPP/PHP est en marche
3. L'URL dans `.env` est à jour
4. Vous avez vidé le cache: `php artisan config:clear`

---

## 🪟 Notes spécifiques pour Windows

### XAMPP sur Windows

Si vous utilisez XAMPP sur Windows, voici quelques astuces:

#### Vérifier le port utilisé par Apache

1. Ouvrez le XAMPP Control Panel
2. Cliquez sur "Config" pour Apache
3. Vérifiez le port dans `httpd.conf` (généralement 80 ou 8080)
4. Utilisez ce port avec ngrok:

```cmd
ngrok http 80
```

ou

```cmd
ngrok http 8080
```

#### Créer un raccourci pour ngrok

1. Créez un fichier `start-ngrok.bat` dans votre dossier de projet:

```bat
@echo off
cd C:\ngrok
ngrok.exe http 80
pause
```

2. Double-cliquez sur ce fichier pour démarrer ngrok rapidement

### Laragon sur Windows

Si vous utilisez Laragon:

1. Laragon utilise généralement le port **80** par défaut
2. Démarrez Laragon
3. Ouvrez CMD ou PowerShell dans le dossier Laragon:

```cmd
cd C:\laragon\www\supreme-music-pro
```

4. Démarrez ngrok:

```cmd
ngrok http 80
```

### Wamp sur Windows

Si vous utilisez Wamp:

1. Wamp utilise le port **80** ou **8080**
2. Vérifiez dans l'icône Wamp (system tray) → Apache → httpd.conf
3. Démarrez ngrok avec le bon port:

```cmd
ngrok http 80
```

### Problème: "Port already in use" sur Windows

Si vous obtenez cette erreur:

1. **Vérifiez quel programme utilise le port**:

```cmd
netstat -ano | findstr :80
```

2. **Arrêtez le service qui bloque**:
   - Skype utilise souvent le port 80
   - IIS (Internet Information Services) peut aussi bloquer
   - Solution: Arrêtez ces services ou changez leur port

3. **Alternative**: Utilisez un autre port pour Apache (ex: 8080) et adaptez ngrok:

```cmd
ngrok http 8080
```

---

## 📝 Checklist rapide

- [ ] ngrok est installé
- [ ] Token d'authentification configuré
- [ ] ngrok est démarré (`ngrok http 80`)
- [ ] URL ngrok notée (ex: `https://abc123.ngrok.io`)
- [ ] `APP_URL` mis à jour dans `.env`
- [ ] Cache vidé (`php artisan config:clear`)
- [ ] Site accessible via l'URL ngrok
- [ ] Test de paiement effectué

---

## 🎉 En production

En production, vous n'aurez PAS besoin de ngrok car vous aurez un vrai domaine:

```bash
APP_URL=https://votre-domaine.com
ORANGE_MONEY_ENVIRONMENT=production
```

---

## 💡 Astuce

Pour éviter de mettre à jour `APP_URL` à chaque fois, vous pouvez:

1. Créer un fichier `.env.ngrok`
2. Y mettre votre configuration ngrok
3. Copier selon besoin:

```bash
# Pour ngrok
cp .env.ngrok .env
php artisan config:clear

# Pour localhost normal
cp .env.local .env
php artisan config:clear
```

---

## 📞 Support

Si vous rencontrez des problèmes:
1. Vérifiez les logs: `tail -f storage/logs/laravel.log`
2. Consultez l'interface ngrok: `http://127.0.0.1:4040`
3. Vérifiez la configuration: `php artisan config:show services.orange_money`

# Instalação da Extensão PostgreSQL para PHP

## 🚨 Problema Identificado
O erro `could not find driver` indica que a extensão PostgreSQL não está instalada no PHP.

## 🔧 Solução - Laragon (Windows)

### 1. Habilitar Extensão PostgreSQL no Laragon

1. **Abra o Laragon**
2. **Clique com botão direito** no ícone do Laragon na bandeja do sistema
3. **Selecione "PHP"** → **"Extensions"**
4. **Procure por "pgsql"** e **marque as opções:**
   - `php_pgsql`
   - `php_pdo_pgsql`
5. **Clique "OK"**
6. **Reinicie o Laragon** (Stop → Start)

### 2. Verificar Instalação

Execute no terminal:
```bash
php -m | findstr pgsql
```

Deve retornar:
```
pdo_pgsql
pgsql
```

### 3. Alternativa Manual (se necessário)

Se não aparecer no Laragon, edite o arquivo `php.ini`:

1. **Localize o php.ini:**
   ```bash
   php --ini
   ```

2. **Abra o arquivo php.ini** e adicione/descomente:
   ```ini
   extension=pgsql
   extension=pdo_pgsql
   ```

3. **Reinicie o Laragon**

## 🔧 Solução Temporária - Ajustar Sessões

Enquanto instala a extensão, vou ajustar a configuração para usar SQLite para sessões:

### ✅ Já Configurado:
- **Sessões alteradas** para usar arquivo em vez de banco
- **Comando de teste** criado: `php artisan test:postgres`

## 🚀 Próximos Passos

### 1. Instalar Extensão PostgreSQL no Laragon

**Método 1 - Interface do Laragon:**
1. Clique com botão direito no ícone do Laragon (bandeja do sistema)
2. Selecione **"PHP"** → **"Extensions"**
3. Marque as opções:
   - ✅ `php_pgsql`
   - ✅ `php_pdo_pgsql`
4. Clique **"OK"**
5. **Reinicie o Laragon** (Stop → Start)

**Método 2 - Arquivo php.ini:**
1. Execute: `php --ini` para localizar o php.ini
2. Abra o arquivo php.ini
3. Adicione/descomente:
   ```ini
   extension=pgsql
   extension=pdo_pgsql
   ```
4. Reinicie o Laragon

### 2. Verificar Instalação

Execute:
```bash
php artisan test:postgres
```

Deve mostrar:
```
✅ pgsql - Instalada
✅ pdo_pgsql - Instalada
✅ pgsql_gs - Conectada com sucesso!
✅ pgsql_ls - Conectada com sucesso!
✅ pgsql_ms - Conectada com sucesso!
```

### 3. Testar Sistema de Registro

Após instalar as extensões:
1. Acesse: `http://localhost/register`
2. Teste criar um usuário
3. Verifique se foi inserido em ambos os bancos

## 🔧 Solução Alternativa - Usar MySQL Temporariamente

Se não conseguir instalar PostgreSQL, posso reconfigurar para usar MySQL temporariamente:

1. **Alterar conexões** no `config/database.php`
2. **Usar MySQL** em vez de PostgreSQL
3. **Manter a mesma lógica** de registro

## 📞 Suporte

Se precisar de ajuda com a instalação:
1. Execute `php artisan test:postgres` para diagnóstico
2. Verifique se o Laragon está atualizado
3. Considere usar MySQL como alternativa temporária

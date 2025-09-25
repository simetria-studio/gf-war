# Alternativa MySQL - Sistema Temporário

## 🚨 Problema
As extensões PostgreSQL não estão instaladas no PHP, causando erro `could not find driver`.

## 🔧 Solução Temporária - Usar MySQL

Posso reconfigurar o sistema para usar MySQL temporariamente, mantendo a mesma lógica de registro.

### Vantagens:
- ✅ **Funciona imediatamente** (MySQL já está disponível)
- ✅ **Mesma lógica** de registro
- ✅ **Fácil migração** para PostgreSQL depois
- ✅ **Teste completo** do sistema

### Desvantagens:
- ⚠️ **Dados temporários** (serão perdidos ao migrar)
- ⚠️ **Estrutura diferente** (mas compatível)

## 🚀 Implementação

### 1. Criar Conexões MySQL

Posso criar conexões MySQL equivalentes:
- `mysql_gs` → banco `gf_gs`
- `mysql_ls` → banco `gf_ls` 
- `mysql_ms` → banco `gf_ms`

### 2. Adaptar Models

Os Models serão adaptados para MySQL:
```php
class Account extends Model
{
    protected $connection = 'mysql_ls';
    protected $table = 'accounts';
    // ... resto igual
}
```

### 3. Manter Lógica

A lógica de registro permanece **exatamente igual**:
- Validação de username
- Geração de ID único
- Hash MD5 da senha
- Inserção em duas tabelas
- Transações

## 📋 Estrutura das Tabelas MySQL

### Tabela `accounts`:
```sql
CREATE TABLE accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    realname VARCHAR(255),
    worldserver INT DEFAULT 0,
    state INT DEFAULT 0,
    charpassword VARCHAR(255),
    health_online_time INT DEFAULT 0,
    health_offline_time INT DEFAULT 0,
    last_save_health_time INT DEFAULT 0,
    use_charpassword BOOLEAN DEFAULT FALSE,
    char_max_num INT DEFAULT 0,
    win_os_bit INT DEFAULT 0,
    email VARCHAR(255)
);
```

### Tabela `tb_user`:
```sql
CREATE TABLE tb_user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    mid VARCHAR(255),
    password VARCHAR(255),
    pwd VARCHAR(255),
    idnum INT,
    byauthority INT DEFAULT 0,
    pvalues INT DEFAULT 0,
    expiredate TIMESTAMP NULL,
    billingrule INT DEFAULT 0,
    status INT DEFAULT 0,
    regdate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lastlogindate TIMESTAMP NULL,
    memberid VARCHAR(255),
    clientip VARCHAR(255),
    updatetime TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    bonus INT DEFAULT 0
);
```

## 🎯 Como Proceder

### Opção 1: Instalar PostgreSQL (Recomendado)
1. Siga as instruções em `INSTALAR_POSTGRESQL.md`
2. Use o sistema original com PostgreSQL
3. Mantém compatibilidade com servidor existente

### Opção 2: Usar MySQL Temporariamente
1. Me informe se quer esta alternativa
2. Crio as configurações MySQL
3. Sistema funciona imediatamente
4. Migração fácil para PostgreSQL depois

## 🤔 Qual Escolher?

**Para desenvolvimento/teste:** MySQL temporário
**Para produção:** PostgreSQL (compatível com servidor)

Me informe qual opção prefere e implemento imediatamente!

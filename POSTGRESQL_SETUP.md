# Configuração PostgreSQL - Múltiplas Conexões

## Configuração Realizada

Foi configurado o Laravel para conectar a múltiplos bancos PostgreSQL conforme solicitado:

### Bancos Configurados:
- **gf_gs** (conexão: `pgsql_gs`)
- **gf_ls** (conexão: `pgsql_ls`) 
- **gf_ms** (conexão: `pgsql_ms`)

### Servidor:
- **Host:** 192.168.155.57
- **Usuário:** postgres
- **Senha:** powerfull
- **Porta:** 5432 (padrão PostgreSQL)

## Arquivos Modificados

### 1. `config/database.php`
- Adicionadas 3 novas conexões PostgreSQL
- Configurada conexão padrão para `pgsql_gs`
- Todas as conexões usam as credenciais fornecidas

### 2. Arquivo `.env` (criar manualmente)
Você precisa criar um arquivo `.env` na raiz do projeto com as seguintes configurações:

```env
# Configuração padrão do banco (gf_gs)
DB_CONNECTION=pgsql_gs
DB_HOST=192.168.155.57
DB_PORT=5432
DB_DATABASE=gf_gs
DB_USERNAME=postgres
DB_PASSWORD=powerfull

# Configurações para múltiplos bancos PostgreSQL
DB_GS_CONNECTION=pgsql_gs
DB_GS_HOST=192.168.155.57
DB_GS_PORT=5432
DB_GS_DATABASE=gf_gs
DB_GS_USERNAME=postgres
DB_GS_PASSWORD=powerfull

DB_LS_CONNECTION=pgsql_ls
DB_LS_HOST=192.168.155.57
DB_LS_PORT=5432
DB_LS_DATABASE=gf_ls
DB_LS_USERNAME=postgres
DB_LS_PASSWORD=powerfull

DB_MS_CONNECTION=pgsql_ms
DB_MS_HOST=192.168.155.57
DB_MS_PORT=5432
DB_MS_DATABASE=gf_ms
DB_MS_USERNAME=postgres
DB_MS_PASSWORD=powerfull
```

## Como Usar

### 1. Usando Query Builder
```php
use Illuminate\Support\Facades\DB;

// Banco gf_gs (conexão padrão)
$gsData = DB::table('sua_tabela')->get();

// Banco gf_ls
$lsData = DB::connection('pgsql_ls')->table('sua_tabela')->get();

// Banco gf_ms
$msData = DB::connection('pgsql_ms')->table('sua_tabela')->get();
```

### 2. Usando Models
```php
class GsModel extends Model
{
    protected $connection = 'pgsql_gs';
    protected $table = 'sua_tabela_gs';
}

class LsModel extends Model
{
    protected $connection = 'pgsql_ls';
    protected $table = 'sua_tabela_ls';
}

class MsModel extends Model
{
    protected $connection = 'pgsql_ms';
    protected $table = 'sua_tabela_ms';
}
```

### 3. Testando Conexões
```php
try {
    DB::connection('pgsql_gs')->getPdo();
    echo "Conexão gf_gs: OK";
    
    DB::connection('pgsql_ls')->getPdo();
    echo "Conexão gf_ls: OK";
    
    DB::connection('pgsql_ms')->getPdo();
    echo "Conexão gf_ms: OK";
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
```

## Equivalência com Código Original

O código PHP original:
```php
$db_gs = pg_connect("host=$server_host dbname=gf_gs user=$db_user password=$db_password");
$db_ls = pg_connect("host=$server_host dbname=gf_ls user=$db_user password=$db_password");
$db_ms = pg_connect("host=$server_host dbname=gf_ms user=$db_user password=$db_password");
```

Agora pode ser substituído por:
```php
$db_gs = DB::connection('pgsql_gs');
$db_ls = DB::connection('pgsql_ls');
$db_ms = DB::connection('pgsql_ms');
```

## Próximos Passos

1. **Criar arquivo `.env`** com as configurações fornecidas acima
2. **Gerar chave da aplicação:** `php artisan key:generate`
3. **Testar conexões** usando os exemplos fornecidos
4. **Instalar extensão PostgreSQL** se necessário: `sudo apt-get install php-pgsql`

## Observações

- A conexão padrão foi configurada para `pgsql_gs`
- Todas as conexões usam as mesmas credenciais fornecidas
- Não foram criadas migrations conforme solicitado
- A configuração está pronta para uso imediato

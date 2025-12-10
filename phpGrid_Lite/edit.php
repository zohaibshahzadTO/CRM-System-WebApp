<?php
// Desabilitar exibição de erros (mas manter logging)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Carregar apenas o necessário do conf.php sem carregar phpGrid.php completo
// Definir constantes diretamente para evitar problemas
if (getenv('DOCKER_ENV') === 'true' || file_exists('/.dockerenv')) {
    define('PHPGRID_DB_HOSTNAME', 'db');
    define('PHPGRID_DB_USERNAME', 'crm_user');
    define('PHPGRID_DB_PASSWORD', 'crm_password');
    define('PHPGRID_DB_NAME', 'custom_crm');
    define('PHPGRID_DB_TYPE', 'mysqli');
    define('PHPGRID_DB_CHARSET', 'utf8mb4');
} else {
    // Fallback para ambiente não-Docker
    define('PHPGRID_DB_HOSTNAME', 'localhost');
    define('PHPGRID_DB_USERNAME', 'root');
    define('PHPGRID_DB_PASSWORD', '');
    define('PHPGRID_DB_NAME', 'custom_crm');
    define('PHPGRID_DB_TYPE', 'mysqli');
    define('PHPGRID_DB_CHARSET', 'utf8mb4');
}

// Carregar ADODB via Composer (nova versão)
require_once(dirname(__FILE__) . '/vendor/adodb/adodb-php/adodb.inc.php');

// Definir header padrão (será alterado para text/plain em caso de sucesso no add)
header('Content-Type: application/json; charset=utf-8');

// Obter dados da requisição
$oper = isset($_POST['oper']) ? $_POST['oper'] : '';
$id = isset($_POST['id']) ? $_POST['id'] : '';

// Conectar ao banco de dados com timeout
try {
    $db = ADONewConnection(PHPGRID_DB_TYPE);
    // Configurar timeout de conexão
    $db->SetFetchMode(ADODB_FETCH_ASSOC);
    $connected = @$db->Connect(PHPGRID_DB_HOSTNAME, PHPGRID_DB_USERNAME, PHPGRID_DB_PASSWORD, PHPGRID_DB_NAME);
    
    if (!$connected) {
        $error_msg = $db->ErrorMsg();
        if (empty($error_msg)) {
            $error_msg = 'Não foi possível conectar ao banco de dados. Verifique se o serviço MySQL está rodando.';
        }
        http_response_code(500);
        echo json_encode(array('success' => false, 'message' => 'Erro ao conectar ao banco de dados: ' . $error_msg, 'id' => ''));
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array('success' => false, 'message' => 'Exceção ao conectar: ' . $e->getMessage(), 'id' => ''));
    exit;
}

if ($oper == 'add') {
    // INSERT - Criar nova nota
    $Date = isset($_POST['Date']) ? $_POST['Date'] : date('Y-m-d');
    $Notes = isset($_POST['Notes']) ? $_POST['Notes'] : '';
    $Is_New_Todo = isset($_POST['Is_New_Todo']) ? intval($_POST['Is_New_Todo']) : 0;
    $Todo_Type_ID = isset($_POST['Todo_Type_ID']) ? intval($_POST['Todo_Type_ID']) : 1;
    $Todo_Desc_ID = isset($_POST['Todo_Desc_ID']) ? intval($_POST['Todo_Desc_ID']) : 1;
    $Todo_Due_Date = isset($_POST['Todo_Due_Date']) && $_POST['Todo_Due_Date'] != '' ? $_POST['Todo_Due_Date'] : null;
    $Contact = isset($_POST['Contact']) ? intval($_POST['Contact']) : 1;
    $Task_Status = isset($_POST['Task_Status']) ? intval($_POST['Task_Status']) : 1;
    $Task_Update = isset($_POST['Task_Update']) && $_POST['Task_Update'] != '' ? $_POST['Task_Update'] : null;
    $Sales_Rep = isset($_POST['Sales_Rep']) ? intval($_POST['Sales_Rep']) : 1;
    
    // Validar se Contact existe
    $check_contact = $db->GetOne("SELECT COUNT(*) FROM contact WHERE id = ?", array($Contact));
    if ($check_contact == 0) {
        http_response_code(400);
        echo json_encode(array('success' => false, 'message' => 'Contact ID ' . $Contact . ' não existe. Use um ID válido (1-6).', 'id' => ''));
        $db->Close();
        exit;
    }
    
    $sql = "INSERT INTO notes (Date, Notes, Is_New_Todo, Todo_Type_ID, Todo_Desc_ID, Todo_Due_Date, Contact, Task_Status, Task_Update, Sales_Rep) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $result = $db->Execute($sql, array($Date, $Notes, $Is_New_Todo, $Todo_Type_ID, $Todo_Desc_ID, $Todo_Due_Date, $Contact, $Task_Status, $Task_Update, $Sales_Rep));
    
    if ($result) {
        $new_id = $db->Insert_ID();
        // jqGrid espera apenas o ID do novo registro para operações de add
        // Mudar Content-Type para text/plain apenas para sucesso
        header('Content-Type: text/plain; charset=utf-8');
        echo $new_id;
    } else {
        $error_msg = $db->ErrorMsg();
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('success' => false, 'message' => $error_msg, 'id' => ''));
    }
    
} elseif ($oper == 'edit') {
    // UPDATE - Atualizar nota existente
    $Date = isset($_POST['Date']) ? $_POST['Date'] : null;
    $Notes = isset($_POST['Notes']) ? $_POST['Notes'] : null;
    $Is_New_Todo = isset($_POST['Is_New_Todo']) ? intval($_POST['Is_New_Todo']) : null;
    $Todo_Type_ID = isset($_POST['Todo_Type_ID']) ? intval($_POST['Todo_Type_ID']) : null;
    $Todo_Desc_ID = isset($_POST['Todo_Desc_ID']) ? intval($_POST['Todo_Desc_ID']) : null;
    $Todo_Due_Date = isset($_POST['Todo_Due_Date']) && $_POST['Todo_Due_Date'] != '' ? $_POST['Todo_Due_Date'] : null;
    $Contact = isset($_POST['Contact']) ? intval($_POST['Contact']) : null;
    $Task_Status = isset($_POST['Task_Status']) ? intval($_POST['Task_Status']) : null;
    $Task_Update = isset($_POST['Task_Update']) && $_POST['Task_Update'] != '' ? $_POST['Task_Update'] : null;
    $Sales_Rep = isset($_POST['Sales_Rep']) ? intval($_POST['Sales_Rep']) : null;
    
    $fields = array();
    $values = array();
    
    if ($Date !== null) { $fields[] = "Date = ?"; $values[] = $Date; }
    if ($Notes !== null) { $fields[] = "Notes = ?"; $values[] = $Notes; }
    if ($Is_New_Todo !== null) { $fields[] = "Is_New_Todo = ?"; $values[] = $Is_New_Todo; }
    if ($Todo_Type_ID !== null) { $fields[] = "Todo_Type_ID = ?"; $values[] = $Todo_Type_ID; }
    if ($Todo_Desc_ID !== null) { $fields[] = "Todo_Desc_ID = ?"; $values[] = $Todo_Desc_ID; }
    if ($Todo_Due_Date !== null) { $fields[] = "Todo_Due_Date = ?"; $values[] = $Todo_Due_Date; }
    if ($Contact !== null) { $fields[] = "Contact = ?"; $values[] = $Contact; }
    if ($Task_Status !== null) { $fields[] = "Task_Status = ?"; $values[] = $Task_Status; }
    if ($Task_Update !== null) { $fields[] = "Task_Update = ?"; $values[] = $Task_Update; }
    if ($Sales_Rep !== null) { $fields[] = "Sales_Rep = ?"; $values[] = $Sales_Rep; }
    
    if (empty($fields)) {
        echo json_encode(array('success' => false, 'message' => 'Nenhum campo para atualizar', 'id' => $id));
    } else {
        $values[] = $id;
        $sql = "UPDATE notes SET " . implode(', ', $fields) . " WHERE id = ?";
        $result = $db->Execute($sql, $values);
        
        if ($result) {
            echo json_encode(array('success' => true, 'message' => '', 'id' => $id));
        } else {
            echo json_encode(array('success' => false, 'message' => $db->ErrorMsg(), 'id' => $id));
        }
    }
    
} elseif ($oper == 'del') {
    // DELETE - Deletar nota
    $sql = "DELETE FROM notes WHERE id = ?";
    $result = $db->Execute($sql, array($id));
    
    if ($result) {
        echo json_encode(array('success' => true, 'message' => '', 'id' => $id));
    } else {
        echo json_encode(array('success' => false, 'message' => $db->ErrorMsg(), 'id' => $id));
    }
    
} else {
    echo json_encode(array('success' => false, 'message' => 'Operação inválida: ' . $oper, 'id' => ''));
}

$db->Close();
?>

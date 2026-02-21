<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$database = "portfolio";

// Validar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Coletar e sanitizar dados
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$whatsapp = isset($_POST['whatsapp']) ? trim($_POST['whatsapp']) : '';
$mensagem = isset($_POST['mensagem']) ? trim($_POST['mensagem']) : '';

// Validar campos obrigatórios
$erros = [];

if (empty($nome) || strlen($nome) < 3) {
    $erros[] = "Nome deve ter pelo menos 3 caracteres";
}

if (empty($whatsapp)) {
    $erros[] = "Número de WhatsApp é obrigatório";
}

if (empty($mensagem) || strlen($mensagem) < 10) {
    $erros[] = "Mensagem deve ter pelo menos 10 caracteres";
}

// Se houver erros, retornar
if (!empty($erros)) {
    $_SESSION['erro'] = implode(", ", $erros);
    header('Location: index.php#contato');
    exit();
}

// Conectar ao banco de dados
$conexao = new mysqli($servername, $username, $password, $database);

// Verificar conexão
if ($conexao->connect_error) {
    $_SESSION['erro'] = "Erro ao conectar ao banco de dados";
    header('Location: index.php#contato');
    exit();
}

// Definir charset
$conexao->set_charset("utf8mb4");

// Preparar e executar INSERT
$stmt = $conexao->prepare("INSERT INTO mensagens (nome, whatsapp, mensagem) VALUES (?, ?, ?)");

if (!$stmt) {
    $_SESSION['erro'] = "Erro ao preparar a query";
    header('Location: index.php#contato');
    exit();
}

$stmt->bind_param("sss", $nome, $whatsapp, $mensagem);

if (!$stmt->execute()) {
    $_SESSION['erro'] = "Erro ao salvar mensagem no banco de dados";
    $stmt->close();
    $conexao->close();
    header('Location: index.php#contato');
    exit();
}

$stmt->close();
$conexao->close();

// Enviar mensagem para WhatsApp do proprietário
$seu_whatsapp = "5551995186403"; // Seu número de WhatsApp
$mensagem_whatsapp = "🤝 *Nova mensagem de contato!*\n\n";
$mensagem_whatsapp .= "📝 *Nome:* " . $nome . "\n";
$mensagem_whatsapp .= "📞 *WhatsApp:* " . $whatsapp . "\n";
$mensagem_whatsapp .= "💬 *Mensagem:* " . $mensagem . "\n";
$mensagem_whatsapp .= "\n_Enviado via formulário de contato do portfólio_";

// Função para enviar via API CallMeBot (gratuita e sem autenticação)
function enviarWhatsApp($numero, $mensagem) {
    $numero = preg_replace('/[^0-9]/', '', $numero); // Remove caracteres não numéricos
    
    // API CallMeBot (gratuita)
    $url = "https://api.callmebot.com/whatsapp.php";
    $data = [
        'phone' => $numero,
        'text' => $mensagem
    ];
    
    // Fazer requisição cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Retornar sucesso se status for 200-299
    return ($httpCode >= 200 && $httpCode < 300);
}

// Tentar enviar para WhatsApp
$whatsapp_enviado = enviarWhatsApp($seu_whatsapp, $mensagem_whatsapp);

// Preparar mensagem de sucesso
$msg_sucesso = "✅ Mensagem salva com sucesso!";
if ($whatsapp_enviado) {
    $msg_sucesso .= " Você também receberá uma cópia no WhatsApp.";
} else {
    $msg_sucesso .= " (Notificação por WhatsApp pode estar temporariamente indisponível)";
}

// Usar sessão para exibir mensagem
session_start();
$_SESSION['sucesso'] = $msg_sucesso;

// Redirecionar para o formulário
header('Location: index.php#contato');
exit();
?>

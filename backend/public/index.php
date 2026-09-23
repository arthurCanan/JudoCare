<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

// Trata preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ProfessorController;
use App\Repositories\ProfessorRepository;
use App\Controllers\AcademiaController;
use App\Controllers\AcompanhamentoController;
use Dotenv\Dotenv;
use App\Controllers\AuthController;
use App\Controllers\FamiliaController;
use App\Controllers\CriancaController;
use App\Controllers\MatriculaController;
use App\Controllers\PsicologoController;
use App\Controllers\SolicitacaoController;
use App\core\AuthGuard;
use App\Repositories\AcademiaRepository;
use App\Repositories\AcompanhamentoRepository;
use App\Repositories\CriancaRepository;
use App\Repositories\FamiliaRepository;
use App\Repositories\MatriculaRepository;
use App\Repositories\PsicologoRepository;
use App\Repositories\UsuarioRepository;
use App\Repositories\SolicitacaoRepository;
use App\Repositories\AgendaRepository;
use App\Controllers\AgendaController;
use App\Controllers\RelatorioController;
use App\Repositories\RelatorioRepository;

header('Content-Type: application/json');

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


$pdo = \App\core\Database::getInstance()->getConnection();

$uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'];

$authController = new AuthController();

// rotas autenticação usuário (rotas não de domínio)
if ($uri === '/auth/register' && $method === 'POST') {
    $authController->register();
    exit;
}

if ($uri === '/auth/login' && $method === 'POST') {
    $authController->login();
    exit;
}

if ($uri === '/auth/me' && $method === 'GET') {
    $authController->me();
    exit;
}

// rotas família
if ($uri === '/familia' && $method === 'POST') {
    $user = AuthGuard::allow('FAMILIA');

    $controller = new FamiliaController(
        new FamiliaRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

if($uri === '/familia/me' && $method === 'GET'){
    $user = AuthGuard::allow('FAMILIA');

    $controller = new FamiliaController(
        new FamiliaRepository($pdo)
    );

    $controller->me($user->sub);
    exit;
}

if(
    preg_match('#^/crianca/(\d+)/familia$#', $uri, $matches)
    && $method === 'GET'
){
    $user = AuthGuard::allowAny([
        'FAMILIA',
        'ACADEMIA',
        'PSICOLOGO'
    ]);

    $controller = new FamiliaController(
        new FamiliaRepository($pdo)
    );

    $controller->showForCrianca((int) $matches[1]);

    exit;
}

// rotas criança crud completo
if ($uri === '/crianca' && $method === 'POST') {
    $user = AuthGuard::allow('FAMILIA');

    $controller = new CriancaController(
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcademiaRepository($pdo),
        new UsuarioRepository()
    );

    $controller->store($user->sub);
    exit;
}

if ($uri === '/crianca' && $method === 'GET') {
    $user = AuthGuard::allowAny(['FAMILIA', 'PSICOLOGO']);

    $controller = new CriancaController(
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcademiaRepository($pdo),
        new UsuarioRepository()
    );

    $controller->index($user->sub);
    exit;
}

if (preg_match('#^/crianca/(\d+)#', $uri, $matches) && $method === 'GET') {
    $user = AuthGuard::allowAny(['FAMILIA', 'ACADEMIA', 'PSICOLOGO']);

    $controller = new CriancaController(
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcademiaRepository($pdo),
        new UsuarioRepository()
    );

    $controller->show($user->sub, (int) $matches[1]);
    exit;
}

if (preg_match('#^/crianca/(\d+)#', $uri, $matches) && $method === 'PUT') {
    $user = AuthGuard::allow('FAMILIA');

    $controller = new CriancaController(
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcademiaRepository($pdo),
        new UsuarioRepository()
    );

    $controller->update($user->sub, (int) $matches[1]);
    exit;
}

if (preg_match('#^/crianca/(\d+)#', $uri, $matches) && $method === 'DELETE') {
    $user = AuthGuard::allow('FAMILIA');

    $controller = new CriancaController(
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcademiaRepository($pdo),
        new UsuarioRepository()
    );

    $controller->destroy($user->sub, (int) $matches[1]);
    exit;
}

// rotas psicólogo 
if ($uri === '/psicologo' && $method === 'POST') {
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new PsicologoController(
        new PsicologoRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

if($uri === '/psicologo/me' && $method === 'GET'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new PsicologoController(
        new PsicologoRepository($pdo)
    );

    $controller->me($user->sub);
    exit;
}

// rotas academia 
if($uri === '/academia' && $method === 'POST'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

if($uri === '/academia/me' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->me($user->sub);
    exit;
}

if(preg_match('#^/academia/(\d+)#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->show($matches[1]);
    exit;   
}

// atualizar academia
if($uri === '/academia' && $method === 'PUT'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->update($user->sub);
    exit;
}

// deletar academia
if($uri === '/academia' && $method === 'DELETE'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->destroy($user->sub);
    exit;
}

// listar todas academias
if($uri === '/academia' && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcademiaController(
        new AcademiaRepository($pdo)
    );

    $controller->index();
    exit;
}

// rotas professor crud completo
if($uri === '/professor' && $method === 'POST'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new ProfessorController(
        new ProfessorRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

if($uri === '/professor' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new ProfessorController(
        new ProfessorRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->index($user->sub);
    exit;
}

if(preg_match('#^/professor/(\d+)#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new ProfessorController(
        new ProfessorRepository($pdo),
        new AcademiaRepository($pdo),
    );

    $controller->show($user->sub, $matches[1]);
    exit;
}

if(preg_match('#^/professor/(\d+)#', $uri, $matches) && $method === 'PUT'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new ProfessorController(
        new ProfessorRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->update($user->sub, $matches[1]);
    exit;
}

if(preg_match('#^/professor/(\d+)#', $uri, $matches) && $method === 'DELETE'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new ProfessorController(
        new ProfessorRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->destroy($user->sub, $matches[1]);
    exit;
}

// rotas acompanhamento crud parcial
if (preg_match('#^/crianca/(\d+)/acompanhamento#', $uri, $matches) && $method === 'POST') {
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->store($user->sub, $matches[1]);
    exit;
}

if($uri === '/crianca/acompanhamento' && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->index($user->sub, $user->tipo_usuario);
    exit;
}



if(preg_match('#^/crianca/acompanhamento/(\d+)#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->show($matches[1], $user->tipo_usuario);
    exit;

}

if(preg_match('#^/crianca/acompanhamento/(\d+)#', $uri, $matches) && $method === 'PUT'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->update($matches[1]);
    exit;
}

// acompanhamentos dashboard 
if($uri === '/crianca/acompanhamento/recentes' && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->indexRecentes($user->sub, $user->tipo_usuario);
    exit;
}

if($uri === '/crianca/acompanhamento/total' && $method === 'GET'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->count($user->sub);
    exit;
}

if(preg_match('#^/crianca/(\d+)/acompanhamento$#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new AcompanhamentoController(
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->showForCrianca($matches[1]);
    exit;
}

// rotas matricula crud parcial
if(preg_match('#^/crianca/(\d+)/matricula#', $uri, $matches) && $method === 'POST'){
        $user = AuthGuard::allow('ACADEMIA');

        $controller = new MatriculaController(
            new MatriculaRepository($pdo),
            new AcademiaRepository($pdo),
            new CriancaRepository($pdo)
        );

        $controller->store($user->sub, $matches[1]);
        exit;
}

if($uri === '/crianca/matricula' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    );

    $controller->index($user->sub);
    exit;
}

if(preg_match('#^/crianca/matricula/(\d+)#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    ); 

    $controller->show($matches[1]);
    exit;
}

if(preg_match('#^/crianca/matricula/(\d+)#', $uri, $matches) && $method === 'PUT'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    ); 

    $controller->update($matches[1]);
    exit;
}

if($uri === '/crianca/matricula/recentes' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    );

    $controller->indexRecentes($user->sub);
    exit;

}

if($uri === '/crianca/matricula/total' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    );

    $controller->count($user->sub);
    exit;
}

if(preg_match('#^/crianca/(\d+)/matricula$#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new MatriculaController(
        new MatriculaRepository($pdo),
        new AcademiaRepository($pdo),
        new CriancaRepository($pdo)
    );

    $controller->showForCrianca($matches[1]);
    exit;
}

// rotas solicitação matrícula

// criar solicitacao
if($uri === '/matricula/solicitacao' && $method === 'POST'){
    $user = AuthGuard::allow('FAMILIA');

    $controller = new SolicitacaoController(
        new SolicitacaoRepository($pdo),
        new CriancaRepository($pdo),
        new AcademiaRepository($pdo),
        new FamiliaRepository($pdo),
        new MatriculaRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

// listar solicitacoes da academia
if($uri === '/matricula/solicitacao' && $method === 'GET'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new SolicitacaoController(
        new SolicitacaoRepository($pdo),
        new CriancaRepository($pdo),
        new AcademiaRepository($pdo),
        new FamiliaRepository($pdo),
        new MatriculaRepository($pdo)
    );

    $controller->index($user->sub);
    exit;
}

if($uri === '/matricula/solicitacao/familia' && $method === 'GET'){
    $user = AuthGuard::allow('FAMILIA');

    $controller = new SolicitacaoController(
        new SolicitacaoRepository($pdo),
        new CriancaRepository($pdo),
        new AcademiaRepository($pdo),
        new FamiliaRepository($pdo),
        new MatriculaRepository($pdo)
    );

    $controller->indexFamilia($user->sub);
    exit;
}

// buscar solicitacao especifica
if(preg_match('#^/matricula/solicitacao/(\d+)$#', $uri, $matches) && $method === 'GET'){
    $user = AuthGuard::allowAny(['ACADEMIA', 'FAMILIA']);

    $controller = new SolicitacaoController(
        new SolicitacaoRepository($pdo),
        new CriancaRepository($pdo),
        new AcademiaRepository($pdo),
        new FamiliaRepository($pdo),
        new MatriculaRepository($pdo)
    );

    $controller->show($matches[1]);
    exit;
}

// atualizar status da solicitacao
if(preg_match('#^/matricula/solicitacao/(\d+)$#', $uri, $matches) && $method === 'PUT'){
    $user = AuthGuard::allow('ACADEMIA');

    $controller = new SolicitacaoController(
        new SolicitacaoRepository($pdo),
        new CriancaRepository($pdo),
        new AcademiaRepository($pdo),
        new FamiliaRepository($pdo),
        new MatriculaRepository($pdo)
    );

    $controller->updateStatus($matches[1]);
    exit;
}

// =========================
// ROTAS AGENDA
// =========================

// CRIAR SESSÃO
if($uri === '/psicologo/agenda' && $method === 'POST'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->store($user->sub);
    exit;
}

// LISTAR AGENDA
if($uri === '/psicologo/agenda' && $method === 'GET'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->index($user->sub);
    exit;
}

// LISTAR PRÓXIMAS SESSÕES
if($uri === '/psicologo/agenda/proximas' && $method === 'GET'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->proximas($user->sub);
    exit;
}

// TOTAL DASHBOARD
if($uri === '/psicologo/agenda/total' && $method === 'GET'){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->count($user->sub);
    exit;
}

// BUSCAR SESSÃO
if(
    preg_match('#^/psicologo/agenda/(\d+)$#', $uri, $matches)
    && $method === 'GET'
){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->show($matches[1]);
    exit;
}

// ATUALIZAR STATUS
if(
    preg_match('#^/psicologo/agenda/(\d+)/status$#', $uri, $matches)
    && $method === 'PATCH'
){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->updateStatus($matches[1]);
    exit;
}

// ATUALIZAR DATA
if(
    preg_match('#^/psicologo/agenda/(\d+)$#', $uri, $matches)
    && $method === 'PUT'
){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->updateData($matches[1]);
    exit;
}

// DELETAR
if(
    preg_match('#^/psicologo/agenda/(\d+)$#', $uri, $matches)
    && $method === 'DELETE'
){
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new AgendaController(
        new AgendaRepository($pdo),
        new PsicologoRepository($pdo),
        new AcompanhamentoRepository($pdo)
    );

    $controller->destroy($matches[1]);
    exit;
}

// =========================
// ROTAS RELATÓRIOS
if (preg_match('#^/acompanhamento/(\d+)/relatorio$#', $uri, $matches) && $method === 'POST') {
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new RelatorioController(
        new RelatorioRepository($pdo),
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->store($user->sub, (int) $matches[1]);
    exit;
}

if ($uri === '/relatorios' && $method === 'GET') {
    $user = AuthGuard::allowany(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new RelatorioController(
        new RelatorioRepository($pdo),
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->index($user->tipo_usuario, $user->sub);
    exit;
}

if (preg_match('#^/relatorio/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $user = AuthGuard::allowAny(['PSICOLOGO', 'FAMILIA', 'ACADEMIA']);

    $controller = new RelatorioController(
        new RelatorioRepository($pdo),
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->show((int) $matches[1], $user->tipo_usuario, $user->sub);
    exit;
}

if (preg_match('#^/relatorio/(\d+)$#', $uri, $matches) && $method === 'PUT') {
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new RelatorioController(
        new RelatorioRepository($pdo),
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->update((int) $matches[1], $user->sub);
    exit;
}

if (preg_match('#^/relatorio/(\d+)$#', $uri, $matches) && $method === 'DELETE') {
    $user = AuthGuard::allow('PSICOLOGO');

    $controller = new RelatorioController(
        new RelatorioRepository($pdo),
        new AcompanhamentoRepository($pdo),
        new PsicologoRepository($pdo),
        new CriancaRepository($pdo),
        new FamiliaRepository($pdo),
        new AcademiaRepository($pdo)
    );

    $controller->destroy((int) $matches[1], $user->sub);
    exit;
}


http_response_code(404);
echo json_encode(['erro' => 'Rota não encontrada']);

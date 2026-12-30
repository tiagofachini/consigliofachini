<?php
// Formulário de contato: envia a mensagem por e-mail usando o mail() do servidor.
// Nenhuma senha é necessária: o envio usa o servidor de e-mail da própria hospedagem.
declare(strict_types=1);

// Destinatários das mensagens do formulário (separados por vírgula).
const DESTINO = 'contato@consigliofachini.com.br, tiago@consigliofachini.com.br, thais@consigliofachini.com.br';
const REMETENTE = 'site@consigliofachini.com.br';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /#contato', true, 303);
    exit;
}

function campo(string $nome, int $max): string {
    $v = trim((string)($_POST[$nome] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}

// Honeypot contra robôs: humanos não veem este campo.
if (campo('website', 200) !== '') {
    header('Location: /obrigado.html', true, 303);
    exit;
}

$nome     = str_replace("\n", ' ', campo('nome', 120));
$empresa  = str_replace("\n", ' ', campo('empresa', 120));
$email    = str_replace("\n", '', campo('email', 160));
$telefone = str_replace("\n", ' ', campo('telefone', 40));
$assunto  = str_replace("\n", ' ', campo('assunto', 80));
$mensagem = campo('mensagem', 4000);

if ($nome === '' || $mensagem === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="pt-BR"><meta charset="utf-8"><title>Verifique os dados</title>'
       . '<p style="font-family:system-ui;padding:40px">Preencha nome, um e-mail válido e a mensagem. '
       . '<a href="/#contato">Voltar ao formulário</a></p></html>';
    exit;
}

$corpo = "Novo contato pelo site consigliofachini.com.br\n\n"
       . "Nome: $nome\nEmpresa: $empresa\nE-mail: $email\nTelefone: $telefone\nAssunto: $assunto\n\n"
       . "Mensagem:\n$mensagem\n";

$headers = [
    'From: Site Consiglio Fachini <' . REMETENTE . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];

$ok = mail(DESTINO, '=?UTF-8?B?' . base64_encode("Contato pelo site: $assunto") . '?=', $corpo, implode("\r\n", $headers));

header('Location: ' . ($ok ? '/obrigado.html' : '/obrigado.html?erro=1'), true, 303);

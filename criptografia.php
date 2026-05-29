<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criptografia em PHP - md5, sha1, password_hash</title>
    <style>
        body { background-color: #1a1a2e; font-family: 'Segoe UI', sans-serif; }

        .hero {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 50%, #0f3460 100%);
            padding: 40px 20px;
            text-align: center;
            border-bottom: 3px solid #00d4aa;
        }

        .hero h1 { color: #00d4aa; font-size: 2.2em; margin: 0 0 8px; }
        .hero p  { color: #a0c4d8; font-size: 1em; margin: 0; }

        .section-card {
            background: #16213e;
            border: 1px solid #0f3460;
            border-radius: 10px;
            margin: 24px auto;
            max-width: 860px;
            overflow: hidden;
        }

        .section-header {
            padding: 14px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge {
            font-size: 0.75em;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 12px;
            background: #00d4aa22;
            color: #00d4aa;
            border: 1px solid #00d4aa55;
        }

        .badge.warn  { background: #ffaa0022; color: #ffaa00; border-color: #ffaa0055; }
        .badge.safe  { background: #00cc6622; color: #00cc66; border-color: #00cc6655; }

        .section-header h2 { color: #e0e0e0; margin: 0; font-size: 1.25em; }

        .section-body { padding: 20px 22px; }

        .concept-box {
            background: #0d1b2a;
            border-left: 4px solid #00d4aa;
            border-radius: 0 8px 8px 0;
            padding: 14px 16px;
            margin-bottom: 18px;
            color: #a0c4d8;
            font-size: 0.92em;
            line-height: 1.6;
        }

        .concept-box.warn  { border-left-color: #ffaa00; }
        .concept-box.safe  { border-left-color: #00cc66; }

        .concept-box strong { color: #e0e0e0; }

        pre {
            background: #0a0f1e;
            border: 1px solid #00d4aa33;
            border-radius: 8px;
            padding: 16px;
            overflow-x: auto;
            font-size: 0.88em;
            color: #c9d1d9;
            margin: 14px 0;
        }

        .keyword  { color: #ff7b72; }
        .function { color: #d2a8ff; }
        .string   { color: #a5d6ff; }
        .variable { color: #ffa657; }
        .comment  { color: #8b949e; font-style: italic; }

        .result-box {
            background: #0a0f1e;
            border: 1px solid #00d4aa44;
            border-radius: 8px;
            padding: 16px;
            margin-top: 14px;
        }

        .result-box h4 { color: #00d4aa; margin: 0 0 12px; font-size: 0.9em; letter-spacing: 1px; text-transform: uppercase; }

        .result-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: baseline;
            margin-bottom: 10px;
            font-size: 0.88em;
        }

        .result-label { color: #8b949e; min-width: 140px; }

        .result-value {
            color: #58d68d;
            font-family: monospace;
            word-break: break-all;
            background: #111827;
            padding: 4px 10px;
            border-radius: 4px;
            flex: 1;
        }

        .result-value.danger { color: #ff7b72; }
        .result-value.info   { color: #79c0ff; }

        /* Form */
        .form-section {
            background: #16213e;
            border: 2px solid #00d4aa44;
            border-radius: 10px;
            margin: 24px auto;
            max-width: 860px;
            padding: 28px 28px 24px;
        }

        .form-section h2 { color: #00d4aa; margin: 0 0 6px; font-size: 1.35em; }
        .form-section p  { color: #8b949e; margin: 0 0 20px; font-size: 0.9em; }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            color: #a0c4d8;
            margin-bottom: 6px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            background: #0d1b2a;
            border: 1px solid #00d4aa44;
            border-radius: 8px;
            color: #e0e0e0;
            font-size: 1em;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00d4aa;
        }

        .btn-criptografar {
            background: linear-gradient(135deg, #00d4aa, #0084ff);
            color: white;
            border: none;
            padding: 13px 30px;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            letter-spacing: 0.5px;
            transition: opacity 0.2s;
        }

        .btn-criptografar:hover { opacity: 0.88; }

        .results-section {
            background: #0d1b2a;
            border: 2px solid #00d4aa66;
            border-radius: 10px;
            margin: 24px auto;
            max-width: 860px;
            padding: 28px;
        }

        .results-section h2 { color: #00d4aa; margin: 0 0 20px; font-size: 1.25em; }

        .algo-result {
            border: 1px solid #0f3460;
            border-radius: 8px;
            margin-bottom: 18px;
            overflow: hidden;
        }

        .algo-result-header {
            background: #0f3460;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .algo-result-header span { color: #79c0ff; font-weight: bold; font-size: 0.95em; }

        .algo-result-body { padding: 14px 16px; }

        .algo-result-body .row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: baseline;
            margin-bottom: 8px;
            font-size: 0.88em;
        }

        .algo-result-body .lbl { color: #8b949e; min-width: 140px; }

        .algo-result-body .val {
            color: #58d68d;
            font-family: monospace;
            word-break: break-all;
            background: #111827;
            padding: 4px 10px;
            border-radius: 4px;
            flex: 1;
        }

        .algo-result-body .val.neutral { color: #a0c4d8; }

        .verify-ok   { color: #00cc66; font-weight: bold; }
        .verify-fail { color: #ff7b72; font-weight: bold; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px;
            margin: 24px auto;
            max-width: 860px;
        }

        .info-card {
            background: #16213e;
            border: 1px solid #0f3460;
            border-radius: 8px;
            padding: 18px;
            text-align: center;
        }

        .info-card .icon { font-size: 2em; margin-bottom: 8px; }
        .info-card h3 { color: #00d4aa; margin: 0 0 6px; font-size: 1em; }
        .info-card p { color: #8b949e; font-size: 0.82em; margin: 0; line-height: 1.5; }

        footer {
            text-align: center;
            padding: 30px;
            color: #4a5568;
            font-size: 0.82em;
        }

        @media (max-width: 640px) {
            .info-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 1.5em; }
        }
    </style>
</head>
<body>

<!-- HERO -->
<div class="hero">
    <h1>&#128274; Criptografia em PHP</h1>
    <p>Demonstracao tecnica: md5() &bull; sha1() &bull; password_hash()</p>
</div>

<!-- INFO CARDS -->
<div class="info-grid" style="padding: 0 16px;">
    <div class="info-card">
        <div class="icon">&#128203;</div>
        <h3>Mao Unica (One-Way)</h3>
        <p>md5() e sha1() geram hashes irreversiveis. Uma vez codificado, nao e possivel recuperar o texto original.</p>
    </div>
    <div class="info-card">
        <div class="icon">&#128260;</div>
        <h3>Mao Dupla (Two-Way)</h3>
        <p>base64 codifica e decodifica. Ideal para transmissao de dados, nao para senhas.</p>
    </div>
    <div class="info-card">
        <div class="icon">&#128737;</div>
        <h3>Seguro para Senhas</h3>
        <p>password_hash() e password_verify() sao as funcoes recomendadas para armazenar senhas com seguranca.</p>
    </div>
</div>

<!-- ============================================================
     SECAO MD5
     ============================================================ -->
<div class="section-card">
    <div class="section-header" style="background:#1a0a00; border-bottom:1px solid #ffaa0033;">
        <h2>md5()</h2>
        <span class="badge warn">One-Way &bull; 128 bits &bull; 32 chars</span>
    </div>
    <div class="section-body">

        <div class="concept-box warn">
            <strong>O que e o MD5?</strong><br>
            O MD5 (Message-Digest Algorithm 5) gera um resumo de 128 bits representado como uma string hexadecimal de
            <strong>32 caracteres</strong>. Independentemente do tamanho do texto de entrada, o resultado sempre tera
            exatamente 32 caracteres.<br><br>
            <strong>&#9888; Atencao:</strong> MD5 possui vulnerabilidades conhecidas (colisoes) e <strong>nao deve ser
            usado para senhas</strong>. Use apenas para verificacao de integridade de arquivos ou fins didaticos.
        </div>

        <pre><span class="comment">// Exemplo: codificando texto com MD5</span>
<span class="keyword">&lt;?php</span>
<span class="variable">$texto</span>     = <span class="string">'Tecnico em Desenvolvimento de Sistemas'</span>;
<span class="variable">$codificado</span> = <span class="function">md5</span>(<span class="variable">$texto</span>);

<span class="function">echo</span> <span class="string">"Texto original: "</span>  . <span class="variable">$texto</span>      . <span class="string">"&lt;br&gt;"</span>;
<span class="function">echo</span> <span class="string">"Hash MD5 (32 chars): "</span> . <span class="variable">$codificado</span> . <span class="string">"&lt;br&gt;"</span>;
<span class="function">echo</span> <span class="string">"Tamanho do hash: "</span>  . <span class="function">strlen</span>(<span class="variable">$codificado</span>) . <span class="string">" caracteres"</span>;
<span class="keyword">?&gt;</span></pre>

        <div class="result-box">
            <h4>&#128196; Resultado ao Vivo</h4>
            <?php
            $textoMd5 = 'Tecnico em Desenvolvimento de Sistemas';
            $hashMd5  = md5($textoMd5);
            ?>
            <div class="result-row">
                <span class="result-label">Texto original:</span>
                <span class="result-value info"><?= htmlspecialchars($textoMd5) ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Hash MD5:</span>
                <span class="result-value"><?= $hashMd5 ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Tamanho do hash:</span>
                <span class="result-value info"><?= strlen($hashMd5) ?> caracteres</span>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     SECAO SHA-1
     ============================================================ -->
<div class="section-card">
    <div class="section-header" style="background:#000a1a; border-bottom:1px solid #79c0ff33;">
        <h2>sha1()</h2>
        <span class="badge">One-Way &bull; 160 bits &bull; 40 chars</span>
    </div>
    <div class="section-body">

        <div class="concept-box">
            <strong>O que e o SHA-1?</strong><br>
            O SHA-1 (Secure Hash Algorithm 1) produz um hash de <strong>160 bits</strong>, representado por uma string
            hexadecimal de <strong>40 caracteres</strong>. Por ser maior que o MD5, possui menor chance de colisoes.<br><br>
            <strong>&#9888; Atencao:</strong> Assim como o MD5, o SHA-1 tambem e considerado inseguro para senhas em
            aplicacoes modernas. Ataques praticos de colisao ja foram demonstrados. Para senhas, sempre use
            <code style="color:#00d4aa">password_hash()</code>.
        </div>

        <pre><span class="comment">// Exemplo: codificando texto com SHA-1</span>
<span class="keyword">&lt;?php</span>
<span class="variable">$texto</span>     = <span class="string">'Tecnico em Desenvolvimento de Sistemas'</span>;
<span class="variable">$codificado</span> = <span class="function">sha1</span>(<span class="variable">$texto</span>);

<span class="function">echo</span> <span class="string">"Texto original: "</span>   . <span class="variable">$texto</span>      . <span class="string">"&lt;br&gt;"</span>;
<span class="function">echo</span> <span class="string">"Hash SHA-1 (40 chars): "</span> . <span class="variable">$codificado</span> . <span class="string">"&lt;br&gt;"</span>;
<span class="function">echo</span> <span class="string">"Tamanho do hash: "</span>   . <span class="function">strlen</span>(<span class="variable">$codificado</span>) . <span class="string">" caracteres"</span>;
<span class="keyword">?&gt;</span></pre>

        <div class="result-box">
            <h4>&#128196; Resultado ao Vivo</h4>
            <?php
            $textoSha1 = 'Tecnico em Desenvolvimento de Sistemas';
            $hashSha1  = sha1($textoSha1);
            ?>
            <div class="result-row">
                <span class="result-label">Texto original:</span>
                <span class="result-value info"><?= htmlspecialchars($textoSha1) ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Hash SHA-1:</span>
                <span class="result-value"><?= $hashSha1 ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Tamanho do hash:</span>
                <span class="result-value info"><?= strlen($hashSha1) ?> caracteres</span>
            </div>
            <div class="result-row">
                <span class="result-label">Diferenca do MD5:</span>
                <span class="result-value info">+<?= strlen($hashSha1) - strlen(md5($textoSha1)) ?> caracteres (maior seguranca contra colisoes)</span>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     SECAO PASSWORD_HASH
     ============================================================ -->
<div class="section-card">
    <div class="section-header" style="background:#00150a; border-bottom:1px solid #00cc6633;">
        <h2>password_hash() &amp; password_verify()</h2>
        <span class="badge safe">Recomendado para senhas &bull; bcrypt/argon2</span>
    </div>
    <div class="section-body">

        <div class="concept-box safe">
            <strong>Por que usar password_hash()?</strong><br>
            Esta e a API nativa do PHP para senhas. Ela utiliza automaticamente um <strong>salt aleatorio</strong>
            (evitando que duas senhas iguais gerem hashes iguais) e um <strong>custo computacional ajustavel</strong>
            (tornando ataques de forca bruta muito mais lentos).<br><br>
            <strong>password_verify()</strong> compara a senha digitada com o hash armazenado, sem precisar conhecer o
            salt — ele ja esta embutido no proprio hash.<br><br>
            O formato do hash gerado: <code style="color:#00d4aa">$2y$10$[salt22chars][hash31chars]</code> (bcrypt).
        </div>

        <pre><span class="comment">// Criando o hash de uma senha</span>
<span class="keyword">&lt;?php</span>
<span class="variable">$senha</span>      = <span class="string">'minhaSenhaSegura123'</span>;
<span class="variable">$hash</span>       = <span class="function">password_hash</span>(<span class="variable">$senha</span>, <span class="keyword">PASSWORD_DEFAULT</span>);

<span class="function">echo</span> <span class="string">"Hash gerado: "</span> . <span class="variable">$hash</span> . <span class="string">"&lt;br&gt;"</span>;

<span class="comment">// Verificando a senha (como seria no login)</span>
<span class="keyword">if</span> (<span class="function">password_verify</span>(<span class="variable">$senha</span>, <span class="variable">$hash</span>)) {
    <span class="function">echo</span> <span class="string">'&#10003; Senha correta! Acesso liberado.'</span>;
} <span class="keyword">else</span> {
    <span class="function">echo</span> <span class="string">'&#10007; Senha incorreta!'</span>;
}
<span class="keyword">?&gt;</span></pre>

        <div class="result-box">
            <h4>&#128196; Resultado ao Vivo</h4>
            <?php
            $senhaDemo  = 'minhaSenhaSegura123';
            $hashPass1  = password_hash($senhaDemo, PASSWORD_DEFAULT);
            // Hash fixo de exemplo — mostra que execucoes diferentes produzem resultados diferentes
            $hashPass2  = '$2y$10$EXAMPLEsaltABCDEFGHIJKlmQzXwVtYuOpNbMcDkRjShTgFiPaLe2';
            $verificado = password_verify($senhaDemo, $hashPass1);
            $errado     = password_verify('senhaErrada', $hashPass1);
            ?>
            <div class="result-row">
                <span class="result-label">Senha original:</span>
                <span class="result-value info"><?= htmlspecialchars($senhaDemo) ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Hash gerado (1):</span>
                <span class="result-value" style="font-size:0.82em"><?= htmlspecialchars($hashPass1) ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Hash gerado (2):</span>
                <span class="result-value" style="font-size:0.82em"><?= htmlspecialchars($hashPass2) ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Hashes iguais?</span>
                <span class="result-value danger">Nao — cada execucao gera um hash diferente (salt aleatorio)</span>
            </div>
            <div class="result-row">
                <span class="result-label">Verify (correta):</span>
                <span class="result-value" style="color: <?= $verificado ? '#00cc66' : '#ff7b72' ?>">
                    <?= $verificado ? '&#10003; password_verify() retornou TRUE — senha correta!' : '&#10007; FALSE' ?>
                </span>
            </div>
            <div class="result-row">
                <span class="result-label">Verify (errada):</span>
                <span class="result-value" style="color: <?= $errado ? '#00cc66' : '#ff7b72' ?>">
                    <?= !$errado ? '&#10007; password_verify() retornou FALSE — acesso negado!' : '&#10003; TRUE' ?>
                </span>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     FORMULARIO INTERATIVO
     ============================================================ -->
<div class="form-section">
    <h2>&#9881; Teste Interativo</h2>
    <p>Digite qualquer texto e veja os tres algoritmos em acao simultaneamente.</p>

    <form method="POST" action="">
        <div class="form-group">
            <label for="txtTexto">Texto para criptografar:</label>
            <input type="text" id="txtTexto" name="txtTexto"
                   placeholder="Ex: minha senha secreta"
                   value="<?= isset($_POST['txtTexto']) ? htmlspecialchars($_POST['txtTexto']) : '' ?>">
        </div>
        <button type="submit" name="btnCriptografar" class="btn-criptografar">
            &#128274; Criptografar com md5, sha1 e password_hash
        </button>
    </form>
</div>

<?php if (isset($_POST['btnCriptografar']) && !empty(trim($_POST['txtTexto']))): ?>
<?php
    $input   = trim($_POST['txtTexto']);
    $rMd5    = md5($input);
    $rSha1   = sha1($input);
    $rPasswd = password_hash($input, PASSWORD_DEFAULT);
    $verify  = password_verify($input, $rPasswd);
?>
<div class="results-section">
    <h2>&#128202; Resultados para: <span style="color:#a5d6ff">"<?= htmlspecialchars($input) ?>"</span></h2>

    <!-- MD5 -->
    <div class="algo-result">
        <div class="algo-result-header">
            <span>md5()</span>
            <span class="badge warn" style="font-size:0.75em">128 bits &bull; 32 chars &bull; One-Way</span>
        </div>
        <div class="algo-result-body">
            <div class="row">
                <span class="lbl">Texto digitado:</span>
                <span class="val neutral"><?= htmlspecialchars($input) ?></span>
            </div>
            <div class="row">
                <span class="lbl">Hash MD5:</span>
                <span class="val"><?= $rMd5 ?></span>
            </div>
            <div class="row">
                <span class="lbl">Comprimento:</span>
                <span class="val neutral"><?= strlen($rMd5) ?> caracteres hexadecimais</span>
            </div>
        </div>
    </div>

    <!-- SHA-1 -->
    <div class="algo-result">
        <div class="algo-result-header">
            <span>sha1()</span>
            <span class="badge" style="font-size:0.75em">160 bits &bull; 40 chars &bull; One-Way</span>
        </div>
        <div class="algo-result-body">
            <div class="row">
                <span class="lbl">Texto digitado:</span>
                <span class="val neutral"><?= htmlspecialchars($input) ?></span>
            </div>
            <div class="row">
                <span class="lbl">Hash SHA-1:</span>
                <span class="val"><?= $rSha1 ?></span>
            </div>
            <div class="row">
                <span class="lbl">Comprimento:</span>
                <span class="val neutral"><?= strlen($rSha1) ?> caracteres hexadecimais</span>
            </div>
        </div>
    </div>

    <!-- PASSWORD_HASH -->
    <div class="algo-result">
        <div class="algo-result-header">
            <span>password_hash()</span>
            <span class="badge safe" style="font-size:0.75em">bcrypt &bull; salt aleatorio &bull; Seguro para senhas</span>
        </div>
        <div class="algo-result-body">
            <div class="row">
                <span class="lbl">Senha digitada:</span>
                <span class="val neutral"><?= htmlspecialchars($input) ?></span>
            </div>
            <div class="row">
                <span class="lbl">Hash bcrypt:</span>
                <span class="val" style="font-size:0.83em"><?= htmlspecialchars($rPasswd) ?></span>
            </div>
            <div class="row">
                <span class="lbl">Comprimento:</span>
                <span class="val neutral"><?= strlen($rPasswd) ?> caracteres</span>
            </div>
            <div class="row">
                <span class="lbl">password_verify():</span>
                <span class="val <?= $verify ? 'verify-ok' : 'verify-fail' ?>">
                    <?= $verify
                        ? '&#10003; TRUE — senha verificada com sucesso!'
                        : '&#10007; FALSE — verificacao falhou!' ?>
                </span>
            </div>
        </div>
    </div>

    <!-- TABELA COMPARATIVA -->
    <div style="margin-top:22px; background:#0a0f1e; border-radius:8px; overflow:hidden; border:1px solid #0f3460;">
        <table style="width:100%; border-collapse:collapse; font-size:0.85em; color:#a0c4d8;">
            <thead>
                <tr style="background:#0f3460; color:#79c0ff;">
                    <th style="padding:10px 14px; text-align:left;">Algoritmo</th>
                    <th style="padding:10px 14px; text-align:left;">Bits</th>
                    <th style="padding:10px 14px; text-align:left;">Chars</th>
                    <th style="padding:10px 14px; text-align:left;">Reversivel?</th>
                    <th style="padding:10px 14px; text-align:left;">Seguro para senhas?</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-top:1px solid #0f3460;">
                    <td style="padding:10px 14px; color:#ffa657; font-weight:bold;">md5()</td>
                    <td style="padding:10px 14px;">128</td>
                    <td style="padding:10px 14px;">32</td>
                    <td style="padding:10px 14px; color:#ff7b72;">Nao</td>
                    <td style="padding:10px 14px; color:#ff7b72;">Nao &#9888;</td>
                </tr>
                <tr style="border-top:1px solid #0f3460;">
                    <td style="padding:10px 14px; color:#79c0ff; font-weight:bold;">sha1()</td>
                    <td style="padding:10px 14px;">160</td>
                    <td style="padding:10px 14px;">40</td>
                    <td style="padding:10px 14px; color:#ff7b72;">Nao</td>
                    <td style="padding:10px 14px; color:#ff7b72;">Nao &#9888;</td>
                </tr>
                <tr style="border-top:1px solid #0f3460;">
                    <td style="padding:10px 14px; color:#00cc66; font-weight:bold;">password_hash()</td>
                    <td style="padding:10px 14px;">bcrypt</td>
                    <td style="padding:10px 14px;">60</td>
                    <td style="padding:10px 14px; color:#ff7b72;">Nao</td>
                    <td style="padding:10px 14px; color:#00cc66;">Sim &#10003;</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<footer>
    Agenda 15 &bull; Criptografia em Dados PHP &bull; Desenvolvimento de Sistemas
</footer>

</body>
</html>

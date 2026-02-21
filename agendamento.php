<?php
require_once 'config.php';
$pdo = Database::getInstance();

// Buscar serviços e barbeiros
$servicos = $pdo->query("SELECT id, nome, preco FROM servicos ORDER BY nome")->fetchAll();
$barbeiros = $pdo->query("SELECT id, nome, whatsapp FROM barbeiros ORDER BY nome")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento - VG Du Corte | Viamão/RS</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS EM LINHA LIMPO E ORGANIZADO */
        :root {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2d2d2d;
            --bg-card: #252525;
            --text-primary: #ffffff;
            --text-secondary: #e0e0e0;
            --accent-gold: #dc143c;
            --border-gold: rgba(220, 20, 60, 0.3);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.7;
        }
        .header {
            position: fixed; top: 0; width: 100%; z-index: 1000;
            background: rgba(26,26,26,0.98); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-gold);
        }
        .navbar {
            max-width: 1400px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.2rem 5%;
        }
        .logo h2 {
            font-family: 'Cinzel', serif; font-size: 1.8rem; font-weight: 700;
            color: var(--text-primary); letter-spacing: 2px;
        }
        .nav-menu { display: flex; list-style: none; gap: 3rem; margin-left: auto; }
        .nav-link {
            color: var(--text-secondary); text-decoration: none;
            font-weight: 500; transition: color 0.3s;
        }
        .nav-link:hover, .nav-link.active { color: var(--accent-gold); }
        .container { max-width: 900px; margin: 0 auto; padding: 160px 5% 80px; }
        .section-title {
            font-family: 'Cinzel', serif; font-size: 3.5rem; text-align: center;
            margin-bottom: 3rem; color: var(--text-primary);
        }
        .form-agendamento {
            background: var(--bg-card); padding: 4rem;
            border-radius: 25px; border: 2px solid var(--border-gold);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .form-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;
        }
        .form-group label {
            display: block; margin-bottom: 0.8rem; font-weight: 600;
            color: var(--accent-gold); font-size: 1.1rem;
        }
        input, select {
            width: 100%; padding: 1.5rem; background: rgba(255,255,255,0.1);
            border: 2px solid var(--bg-primary); border-radius: 15px;
            color: var(--text-primary); font-size: 1.1rem;
        }
        input:focus, select:focus {
            outline: none; border-color: var(--accent-gold);
            background: rgba(255,255,255,0.15);
        }
        .btn {
            width: 100%; padding: 1.8rem; border: none; border-radius: 50px;
            font-size: 1.2rem; font-weight: 600; cursor: pointer;
            background: linear-gradient(45deg, var(--accent-gold), #b71c1c);
            color: white; transition: all 0.4s; text-transform: uppercase;
            margin-top: 1.25rem; /* espaçamento antes do botão */
        }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 20px 40px rgba(220,20,60,0.4); }
        .btn:disabled { opacity: 0.7; cursor: not-allowed; }
        .mensagem {
            margin-top: 1.5rem; padding: 1.5rem; border-radius: 15px;
            text-align: center; font-weight: 600; display: none;
        }
        .mensagem.sucesso { background: rgba(37,211,102,0.2); color: #25D366; border: 2px solid #25D366; }
        .mensagem.erro { background: rgba(230,57,70,0.2); color: #e63946; border: 2px solid #e63946; }
        .loading { display: none; text-align: center; margin-top: 1rem; color: var(--accent-gold); }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .section-title { font-size: 2.5rem; }
            .container { padding: 180px 5% 60px; }
            .btn { margin-top: 1rem; }
        }

        <style>
    /* ... mantenha todo o CSS anterior e ADICIONE/ALTERE estas partes: */

    /* HEADER MELHORADO */
    .header {
        position: fixed; top: 0; width: 100%; z-index: 1000;
        background: rgba(26,26,26,0.98); backdrop-filter: blur(20px);
        border-bottom: 2px solid rgba(220,20,60,0.3);
        box-shadow: 0 4px 30px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }
    .header.scrolled {
        background: rgba(26,26,26,0.99);
        box-shadow: 0 8px 40px rgba(0,0,0,0.5);
        border-bottom-color: rgba(220,20,60,0.5);
    }
    .navbar {
        max-width: 1400px; margin: 0 auto;
        display: flex; justify-content: space-between; align-items: center;
        padding: 1.5rem 5%; /* Aumentado de 1.2rem */
    }
    .logo h2 {
        font-family: 'Cinzel', serif; font-size: 2rem; /* Aumentado */
        font-weight: 700; color: var(--text-primary); 
        letter-spacing: 3px; /* Mais elegante */
        margin: 0;
    }
    .logo i { color: var(--accent-gold); margin-right: 0.5rem; }
    
    .nav-menu { 
        display: flex; list-style: none; gap: 2.5rem; margin-left: auto; /* Gap menor */
    }
    .nav-link {
        color: var(--text-secondary); text-decoration: none;
        font-weight: 500; font-size: 1.1rem; /* Aumentado */
        padding: 0.5rem 0; transition: all 0.3s ease;
        position: relative; text-transform: uppercase;
        letter-spacing: 1px;
    }
    .nav-link::after {
        content: ''; position: absolute; bottom: 0; left: 0;
        width: 0; height: 2px; background: var(--accent-gold);
        transition: width 0.3s ease;
    }
    .nav-link:hover::after,
    .nav-link.active::after { width: 100%; }
    .nav-link:hover, .nav-link.active { 
        color: var(--accent-gold); 
        text-shadow: 0 0 10px rgba(220,20,60,0.5);
    }

    /* CONTAINER COM MAIS ESPAÇO TOPO */
    .container { 
        max-width: 900px; margin: 0 auto; 
        padding: 200px 5% 80px; /* Aumentado de 160px para 200px */
        min-height: 100vh;
    }

    /* BOTÃO COM ESPAÇAMENTO PERFEITO */
    .form-agendamento {
        background: var(--bg-card); padding: 4rem 4rem 4.5rem; /* mais padding-bottom */
        border-radius: 25px; border: 2px solid var(--border-gold);
        box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        position: relative;
    }

    /* ESPAÇAMENTO ANTES DO BOTÃO */
    .form-group:last-of-type {
        margin-bottom: 3.5rem; /* maior espaço antes do botão */
    }

    .btn {
        width: 100%; 
        padding: 1.8rem 3rem; /* Padding lateral maior */
        margin-top: 2rem; /* espaçamento maior antes do botão */
        border: none; border-radius: 50px;
        font-size: 1.25rem; /* Fonte maior */
        font-weight: 700; /* Mais bold */
        cursor: pointer;
        background: linear-gradient(45deg, var(--accent-gold), #b71c1c);
        color: white; 
        transition: all 0.4s cubic-bezier(0.25,0.46,0.45,0.94);
        text-transform: uppercase; letter-spacing: 1.5px;
        display: flex; align-items: center; justify-content: center;
        gap: 1rem;
        box-shadow: 0 10px 30px rgba(220,20,60,0.3);
        position: relative; overflow: hidden;
    }
    .btn::before {
        content: ''; position: absolute; top: 0; left: -100%;
        width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }
    .btn:hover::before { left: 100%; }
    .btn:hover { 
        transform: translateY(-5px) scale(1.02); 
        box-shadow: 0 25px 50px rgba(220,20,60,0.5);
        background: linear-gradient(45deg, #b71c1c, var(--accent-gold));
    }
    .btn:active { transform: translateY(-2px) scale(1.01); }
    .btn:disabled { 
        opacity: 0.7; cursor: not-allowed; 
        transform: none; box-shadow: none;
    }

    /* RESPONSIVO HEADER */
    @media (max-width: 768px) {
        .navbar { padding: 1.2rem 5%; }
        .logo h2 { font-size: 1.6rem; }
        .nav-menu { gap: 1.5rem; }
        .nav-link { font-size: 1rem; }
        .container { padding: 220px 5% 60px; } /* Mais espaço mobile */
        .form-agendamento { padding: 2.5rem 2rem 2rem; }
        .btn { padding: 1.6rem 2.5rem; font-size: 1.15rem; margin-top: 1.25rem; }
    }

    /* SCROLL EFFECT HEADER */

    /* Garantir que botões-links não tenham sublinhado */
    .btn, .btn-card, .btn-whatsapp-sm, .whatsapp-float {
        text-decoration: none;
    }

    /* Melhor visibilidade das mensagens */
    .mensagem { position: relative; z-index: 1100; font-size: 1rem; padding: 1rem 1.25rem; }
    .loading { position: relative; z-index: 1100; margin-top: 1rem; }

    /* Contraste para selects e opções */
    select {
        background: rgba(255,255,255,0.06);
        color: var(--text-primary);
        border: 2px solid var(--bg-primary);
        -webkit-appearance: none; -moz-appearance: none; appearance: none;
    }
    select:focus {
        background: rgba(255,255,255,0.08);
        border-color: var(--accent-gold);
        color: var(--text-primary);
    }
    select option {
        background: var(--bg-card);
        color: var(--text-primary);
    }
</style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <nav class="navbar">
            <div class="logo">
                <h2><i class="fas fa-cut"></i> VG Du Corte</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="inicio.php" class="nav-link">Início</a></li>
                <li><a href="inicio.php#cortes" class="nav-link">Cortes</a></li>
                <li><a href="inicio.php#barbeiros" class="nav-link">Barbeiros</a></li>
                <li><a href="agendamento.php" class="nav-link active">Agendar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <section>
            <h2 class="section-title">Agende Seu Corte <i class="fas fa-calendar-check"></i></h2>
            
            <form id="formAgendamento" class="form-agendamento">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label>Telefone/WhatsApp *</label>
                        <input type="tel" id="telefone" name="telefone" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Serviço *</label>
                        <select id="servico" name="servico_id" required>
                            <option value="">Escolha seu corte</option>
                            <?php foreach ($servicos as $s): ?>
                                <option value="<?= $s['id'] ?>" data-preco="<?= $s['preco'] ?>">
                                    <?= htmlspecialchars($s['nome']) ?> - R$ <?= number_format($s['preco'], 2, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Barbeiro *</label>
                        <select id="barbeiro" name="barbeiro_id" required>
                            <option value="">Escolha o barbeiro</option>
                            <?php foreach ($barbeiros as $b): ?>
                                <option value="<?= $b['id'] ?>" data-whatsapp="<?= $b['whatsapp'] ?>">
                                    <?= htmlspecialchars($b['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Data * (Seg-Sáb)</label>
                        <input type="date" id="data" name="data" required>
                    </div>
                    <div class="form-group">
                        <label>Horário * (08:00-22:00)</label>
                        <input type="time" id="horario" name="horario" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Forma de Pagamento *</label>
                    <select id="pagamento" name="pagamento" required>
                        <option value="">Selecione</option>
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="Pix">Pix</option>
                        <option value="Cartão">Cartão</option>
                    </select>
                </div>

                <button type="submit" class="btn" id="btnSubmit">
                    Confirmar Agendamento <i class="fas fa-arrow-right"></i>
                </button>
                
                <div class="loading" id="loading">
                    <i class="fas fa-spinner fa-spin"></i> Salvando no sistema...
                </div>
                <div id="mensagem" class="mensagem"></div>
            </form>
        </section>
    </div>

    <script>
        // JavaScript organizado e funcional
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formAgendamento');
            const mensagem = document.getElementById('mensagem');
            const loading = document.getElementById('loading');
            const dataInput = document.getElementById('data');
            const horarioInput = document.getElementById('horario');

            // Data mínima (hoje)
            const hoje = new Date().toISOString().split('T')[0];
            dataInput.min = hoje;
            horarioInput.min = '08:00';
            horarioInput.max = '22:00';

            // Validação data (não domingo)
            dataInput.addEventListener('change', function() {
                const data = new Date(this.value);
                if (data.getDay() === 0) {
                    this.value = '';
                    showMessage('❌ Domingo fechado! Escolha Seg-Sáb.', 'erro');
                }
            });

            // Máscara telefone
            document.getElementById('telefone').addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{4,5})(\d{4})/, '$1-$2');
                this.value = value.substring(0, 15);
            });

            // Submit form
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = document.getElementById('btnSubmit');
                btn.disabled = true;
                loading.style.display = 'block';
                mensagem.style.display = 'none';

                

                const formData = new FormData(form);
                
                fetch('salvar_agendamento.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Abrir WhatsApp do barbeiro
                        const barbeiroSelect = document.getElementById('barbeiro');
                        const whatsapp = barbeiroSelect.selectedOptions[0].dataset.whatsapp;
                        const servicoSelect = document.getElementById('servico');
                        const preco = servicoSelect.selectedOptions[0].dataset.preco;
                        
                        const dataBR = formData.get('data').split('-').reverse().join('/');
                        const mensagemWhatsApp = `🚀 *VG DU CORTE - AGENDAMENTO CONFIRMADO* 💈

*Cliente:* ${formData.get('nome')}
*Contato:* ${formData.get('telefone')}
*Serviço:* ${servicoSelect.selectedOptions[0].text}
*Valor:* R$ ${preco}
*Barbeiro:* ${barbeiroSelect.selectedOptions[0].text}
*Data:* ${dataBR}
*Horário:* ${formData.get('horario')}
*Pagamento:* ${formData.get('pagamento')}

✅ *AGENDAMENTO ID: ${data.id}*`;

                        setTimeout(() => {
                            window.open(`https://wa.me/${whatsapp}?text=${encodeURIComponent(mensagemWhatsApp)}`, '_blank');
                            showMessage('✅ Agendamento salvo e enviado ao WhatsApp!', 'sucesso');
                            form.reset();
                            loading.style.display = 'none';
                            btn.disabled = false;
                        }, 1000);
                    } else {
                        showMessage(data.error || 'Erro ao salvar agendamento', 'erro');
                        loading.style.display = 'none';
                        btn.disabled = false;
                    }
                })
                .catch(() => {
                    showMessage('Erro de conexão. Tente novamente.', 'erro');
                    loading.style.display = 'none';
                    btn.disabled = false;
                });
            });

            function showMessage(text, type) {
                mensagem.textContent = text;
                mensagem.className = `mensagem ${type}`;
                mensagem.style.display = 'block';
                setTimeout(() => mensagem.style.display = 'none', 5000);
            }
        });

        window.addEventListener('scroll', () => {
        document.querySelector('.header').classList.toggle('scrolled', window.scrollY > 50);
    });
    </script>
</body>
</html>

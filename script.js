// BARBEIROS VG DU CORTE - VIAMÃO/RS
const barbeiros = {
    'Brayan': '5551990154158',
    'Vitor Gruszczynski': '5551994826782'
};

// MENU MOBILE
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
    });
});

// CARDS PREENCHEM FORM
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', (e) => {
        if (e.target.classList.contains('btn-card')) return;
        const servico = card.dataset.servico;
        const preco = card.dataset.preco;
        if (servico) {
            document.getElementById('servico').value = servico;
            document.getElementById('agendamento').scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// WHATSAPP BARBEIROS
document.querySelectorAll('.card-barbeiro .btn-whatsapp-sm').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const whatsapp = btn.closest('.card-barbeiro').dataset.whatsapp;
        const nome = btn.closest('.card-barbeiro').dataset.nome;
        window.open(`https://wa.me/${whatsapp}?text=Olá ${nome}! Tudo bem?`, '_blank');
    });
});

// VALIDAÇÃO HORÁRIOS (Seg-Sáb 08:00-22:00)
document.addEventListener('DOMContentLoaded', () => {
    const hoje = new Date().toISOString().split('T')[0];
    document.getElementById('data').min = hoje;
    document.getElementById('horario').min = '08:00';
    document.getElementById('horario').max = '22:00';
});

document.getElementById('data').addEventListener('change', function() {
    const data = new Date(this.value);
    const hoje = new Date();
    hoje.setHours(0,0,0,0);
    
    if (data < hoje) {
        this.value = ''; 
        showMessage('❌ Data deve ser hoje ou futura!', 'erro');
        return;
    }
    
    if (data.getDay() === 0) { // Domingo
        this.value = '';
        showMessage('❌ Fechado DOMINGO! Escolha Seg-Sáb.', 'erro');
    }
});

document.getElementById('horario').addEventListener('change', function() {
    const hora = this.value;
    if (hora < '08:00' || hora > '22:00') {
        this.value = '';
        showMessage('❌ Horário: apenas 08:00 às 22:00!', 'erro');
    }
});

// FORM WHATSAPP AUTOMÁTICO DO BARBEIRO
document.getElementById('form-agendamento').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = this.querySelector('button');
    btn.disabled = true;
    btn.textContent = 'Enviando...';
    
    // DADOS
    const nome = document.getElementById('nome').value;
    const telefone = document.getElementById('telefone').value;
    const servico = document.getElementById('servico').value;
    const barbeiro = document.getElementById('barbeiro').value;
    const data = document.getElementById('data').value;
    const horario = document.getElementById('horario').value;
    const pagamento = document.getElementById('pagamento').value;
    
    // VALIDAÇÕES FINAIS
    const dataObj = new Date(data);
    if (dataObj.getDay() === 0) {
        showMessage('❌ Domingo fechado!', 'erro');
        btn.disabled = false;
        btn.innerHTML = 'Confirmar Agendamento <i class="fas fa-arrow-right"></i>';
        return;
    }
    
    // WHATSAPP DO BARBEIRO CORRETO
    const whatsappBarbeiro = barbeiros[barbeiro];
    const dataBR = data.split('-').reverse().join('/');
    const preco = this.querySelector('select[name="servico"] option:checked').text.match(/R\$ (\d+)/)?.[1] || '30-130';
    
    const mensagemWhatsApp = `🚀 *VG DU CORTE - NOVO AGENDAMENTO* 💈

*Cliente:* ${nome}
*Contato:* ${telefone}
*Serviço:* ${servico}
*Valor:* R$ ${preco}
*Barbeiro:* ${barbeiro}
*Data:* ${dataBR}
*Horário:* ${horario}
*Pagamento:* ${pagamento}

*CONFIRME este agendamento!*
Barreto Viana 100 Viamão/RS`;

    // ABRIR WHATSAPP DO BARBEIRO
    const urlWhatsApp = `https://wa.me/${whatsappBarbeiro}?text=${encodeURIComponent(mensagemWhatsApp)}`;
    
    setTimeout(() => {
        showMessage('✅ Agendamento enviado ao WhatsApp do barbeiro!', 'sucesso');
        window.open(urlWhatsApp, '_blank');
        this.reset();
        btn.disabled = false;
        btn.innerHTML = 'Confirmar Agendamento <i class="fas fa-arrow-right"></i>';
    }, 1500);
});

function showMessage(texto, tipo) {
    const mensagem = document.getElementById('mensagem');
    mensagem.textContent = texto;
    mensagem.className = `mensagem ${tipo}`;
    mensagem.style.display = 'block';
    setTimeout(() => mensagem.style.display = 'none', 4000);
}

// MÁSCARA TELEFONE
document.getElementById('telefone').addEventListener('input', function() {
    let value = this.value.replace(/\D/g, '');
    value = value.replace(/(\d{2})(\d)/, '($1) $2');
    value = value.replace(/(\d{4,5})(\d{4})/, '$1-$2');
    this.value = value.substring(0, 15);
});

// Header Scroll Effect
window.addEventListener('scroll', () => {
    document.querySelector('.header').classList.toggle('scrolled', window.scrollY > 100);
});

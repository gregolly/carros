export default function initSendEmail() {
document.addEventListener('submit', function(e) {
    // Verifica se o formulário enviado é o de interesse
    if (e.target && e.target.id === 'form-interesse') {
        e.preventDefault();
        
        // Busca o botão de dentro do formulário que foi enviado
        const btn = e.target.querySelector('button[data-zap]');
        const nome = document.getElementById('lead_nome').value;
        const tel = document.getElementById('lead_tel').value;
        
        const veiculo = btn.getAttribute('data-veiculo');
        const zap = btn.getAttribute('data-zap');

        // Monta a mensagem
        const texto = `Olá! Meu nome é ${nome}.%0A` +
                      `Tenho interesse no veículo: *${veiculo}*%0A` +
                      `Meu contato é: ${tel}.`;
        
        const url = `https://api.whatsapp.com/send?phone=${zap}&text=${texto}`;
        
        console.log("Redirecionando para:", url);
        window.open(url, '_blank');
    }
});
}
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const valorInput = document.getElementById('valor');
    const tipoSelect = document.getElementById('tipo');
    
    form.addEventListener('submit', function(event) {
        const valor = parseFloat(valorInput.value);
        const tipo = tipoSelect.value;

        if (tipo === 'receita' && valor <= 0) {
            alert('Uma receita deve ser um valor positivo!');
            event.preventDefault();
        } else if (tipo === 'despesa' && valor >= 0) {
            alert('Uma despesa deve ser um valor negativo!');
            event.preventDefault();
        }
    });

    function atualizarCorDoSaldo() {
        const saldoElemento = document.getElementById('saldo');
        const saldoTexto = saldoElemento.textContent;
        const saldoValor = parseFloat(saldoTexto.replace('R$', '').replace(',', '.'));
        
        if (saldoValor < 0) {
            saldoElemento.style.color = 'var(--cor-despesa)';
        } else {
            saldoElemento.style.color = 'var(--cor-receita)';
        }
    }
    
    atualizarCorDoSaldo();
});
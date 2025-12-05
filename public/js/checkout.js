document.addEventListener('DOMContentLoaded', function() {
    
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const form = document.getElementById('checkout-form');

    function updatePaymentUI() {
        // 1. Reset: Esconde detalhes E desativa todos os inputs opcionais
        document.querySelectorAll('.payment-details').forEach(el => {
            el.classList.add('d-none');
            el.querySelectorAll('input').forEach(input => input.disabled = true);
        });

        // 2. Reset visual das caixas
        document.querySelectorAll('.payment-option').forEach(lbl => {
            lbl.classList.remove('selected-method', 'border-primary');
        });
        
        const selected = document.querySelector('input[name="payment_method"]:checked');
        
        if (selected) {
            const parentLabel = selected.closest('label');
            if (parentLabel) parentLabel.classList.add('selected-method', 'border-primary');
            
            if (selected.value === 'credit_card') {
                const ccDetails = document.getElementById('details-cc');
                if (ccDetails) {
                    ccDetails.classList.remove('d-none');
                    ccDetails.querySelectorAll('input').forEach(input => input.disabled = false);
                }
            } 
            else if (selected.value === 'mbway') {
                const mbwayDetails = document.getElementById('details-mbway');
                if (mbwayDetails) {
                    mbwayDetails.classList.remove('d-none');
                    mbwayDetails.querySelectorAll('input').forEach(input => input.disabled = false);
                }
            }
        }
    }

    radios.forEach(radio => {
        radio.addEventListener('change', updatePaymentUI);
    });

    updatePaymentUI();

    if (form) {
        form.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>A processar...';
        });
    }
});
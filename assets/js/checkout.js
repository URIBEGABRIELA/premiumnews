const culqi = new Culqi({
    publicKey: 'your-public-key'
});

document.getElementById('pay-button').addEventListener('click', function () {
    const email = document.getElementById('email').value;

    if (!email) {
        alert('Por favor, ingresa un correo electrónico.');
        return;
    }

    culqi.settings({
        title: 'Suscripción Premium',
        currency: 'PEN',
        description: 'Suscripción Premium News',
        amount: 999
    });

    culqi.open();
});

culqi.on('token', function (token) {
    // Enviar el token al servidor para procesar el pago
    document.getElementById('payment-form').submit();
});

<?php
/**
 * Vista: Checkout para procesar pago
 * Formulario de pago con integración de Culqi
 */

$plan = $plan ?? null;
$usuario = $usuario ?? null;

if (!$plan) {
    header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo htmlspecialchars($plan['nombre']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --premium-color: #f39c12;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .checkout-container {
            max-width: 900px;
            margin: 50px auto;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 25px;
        }

        .plan-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .plan-summary h5 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .price-breakdown {
            border-top: 2px solid #dee2e6;
            padding-top: 15px;
            margin-top: 15px;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--premium-color);
        }

        .btn-pay {
            background: var(--premium-color);
            color: white;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 30px;
            border: none;
            transition: all 0.3s;
        }

        .btn-pay:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }

        .security-badge {
            text-align: center;
            padding: 20px;
            background: #e8f5e9;
            border-radius: 10px;
            margin-top: 20px;
        }

        .security-badge i {
            font-size: 2rem;
            color: #4caf50;
            margin-bottom: 10px;
        }

        .payment-methods {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .payment-methods img {
            height: 30px;
            opacity: 0.7;
            transition: all 0.3s;
        }

        .payment-methods img:hover {
            opacity: 1;
            transform: scale(1.1);
        }
    </style>
</head>
<body>

    <div class="container checkout-container">
        
        <div class="text-center mb-4">
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver a planes
            </a>
        </div>

        <div class="row">
            
            <!-- Resumen del plan -->
            <div class="col-md-5">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-shopping-cart"></i> Resumen de compra
                        </h5>
                        
                        <div class="plan-summary">
                            <h5>
                                <i class="fas fa-crown"></i> 
                                Plan <?php echo htmlspecialchars($plan['nombre']); ?>
                            </h5>
                            <p class="text-muted mb-3">
                                <?php echo htmlspecialchars($plan['descripcion']); ?>
                            </p>

                            <ul class="list-unstyled">
                                <?php if ($plan['limite_articulos']): ?>
                                    <li><i class="fas fa-check text-success"></i> <?php echo $plan['limite_articulos']; ?> artículos/mes</li>
                                <?php else: ?>
                                    <li><i class="fas fa-infinity text-success"></i> Artículos ilimitados</li>
                                <?php endif; ?>
                                <li><i class="fas fa-check text-success"></i> Sin publicidad</li>
                                <li><i class="fas fa-check text-success"></i> Newsletters exclusivos</li>
                                <?php if ($plan['acceso_archivo']): ?>
                                    <li><i class="fas fa-check text-success"></i> Acceso al archivo</li>
                                <?php endif; ?>
                                <?php if ($plan['acceso_club']): ?>
                                    <li><i class="fas fa-check text-success"></i> Club de suscriptores</li>
                                <?php endif; ?>
                            </ul>

                            <div class="price-breakdown">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <strong>S/. <?php echo number_format($plan['precio_mensual'], 2); ?></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Periodicidad:</span>
                                    <strong id="periodicidad-display">Mensual</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 mb-0">Total:</span>
                                    <span class="total-amount" id="total-amount">
                                        S/. <?php echo number_format($plan['precio_mensual'], 2); ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <small>La suscripción se renovará automáticamente. Puedes cancelar en cualquier momento.</small>
                        </div>
                    </div>
                </div>

                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <h6>Pago 100% Seguro</h6>
                    <small class="text-muted">Protegido por encriptación SSL</small>
                </div>
            </div>

            <!-- Formulario de pago -->
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-credit-card"></i> Información de pago
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <form id="payment-form" method="POST" action="<?php echo BASE_URL; ?>/index.php?controlador=pago&accion=procesarPago">
                            
                            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                            <input type="hidden" name="culqi_token" id="culqi_token">

                            <!-- Periodicidad -->
                            <div class="mb-4">
                                <label class="form-label"><strong>Selecciona la periodicidad:</strong></label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="periodicidad" id="mensual" value="mensual" checked>
                                    <label class="btn btn-outline-primary" for="mensual">
                                        <i class="fas fa-calendar-alt"></i> Mensual
                                        <br><small>S/. <?php echo number_format($plan['precio_mensual'], 2); ?>/mes</small>
                                    </label>

                                    <input type="radio" class="btn-check" name="periodicidad" id="anual" value="anual">
                                    <label class="btn btn-outline-primary" for="anual">
                                        <i class="fas fa-calendar-check"></i> Anual
                                        <br><small>S/. <?php echo number_format($plan['precio_anual'], 2); ?>/año</small>
                                        <span class="badge bg-success">Ahorra 20%</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Información del usuario -->
                            <div class="mb-3">
                                <label class="form-label">Nombre completo</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nombre" 
                                       value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" 
                                       readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" 
                                       readonly>
                            </div>

                            <hr class="my-4">

                            <!-- Datos de tarjeta -->
                            <h5 class="mb-3">Datos de la tarjeta</h5>

                            <div class="mb-3">
                                <label class="form-label">Número de tarjeta</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="card-number" 
                                       placeholder="4111 1111 1111 1111"
                                       maxlength="19"
                                       required>
                                <small class="text-muted">Tarjeta de prueba: 4111 1111 1111 1111</small>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Mes</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="exp-month" 
                                           placeholder="12"
                                           maxlength="2"
                                           required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Año</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="exp-year" 
                                           placeholder="2025"
                                           maxlength="4"
                                           required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">CVV</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="cvv" 
                                           placeholder="123"
                                           maxlength="4"
                                           required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email de la tarjeta</label>
                                <input type="email" 
                                       class="form-control" 
                                       id="card-email" 
                                       value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>"
                                       required>
                            </div>

                            <!-- Términos y condiciones -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terminos" required>
                                    <label class="form-check-label" for="terminos">
                                        Acepto los <a href="#" target="_blank">términos y condiciones</a> 
                                        y la <a href="#" target="_blank">política de privacidad</a>
                                    </label>
                                </div>
                            </div>

                            <!-- Botón de pago -->
                            <button type="button" class="btn btn-pay w-100" id="btn-pagar">
                                <i class="fas fa-lock"></i> Pagar S/. <span id="btn-amount"><?php echo number_format($plan['precio_mensual'], 2); ?></span>
                            </button>

                            <div class="payment-methods">
                                <img src="https://static.culqi.com/v2/v2/static/img/cards/visa.png" alt="Visa">
                                <img src="https://static.culqi.com/v2/v2/static/img/cards/mastercard.png" alt="Mastercard">
                                <img src="https://static.culqi.com/v2/v2/static/img/cards/amex.png" alt="Amex">
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.culqi.com/js/v4"></script>
    
    <script>
        // Configuración de Culqi
        Culqi.publicKey = '<?php echo CULQI_PUBLIC_KEY; ?>';
        
        const precioMensual = <?php echo $plan['precio_mensual']; ?>;
        const precioAnual = <?php echo $plan['precio_anual']; ?>;

        // Cambiar entre mensual y anual
        document.querySelectorAll('input[name="periodicidad"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const periodicidad = this.value;
                const monto = periodicidad === 'mensual' ? precioMensual : precioAnual;
                
                document.getElementById('total-amount').textContent = 'S/. ' + monto.toFixed(2);
                document.getElementById('btn-amount').textContent = monto.toFixed(2);
                document.getElementById('periodicidad-display').textContent = periodicidad === 'mensual' ? 'Mensual' : 'Anual';
            });
        });

        // Formatear número de tarjeta
        document.getElementById('card-number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue;
        });

        // Procesar pago
        document.getElementById('btn-pagar').addEventListener('click', function() {
            const terminos = document.getElementById('terminos');
            
            if (!terminos.checked) {
                alert('Debes aceptar los términos y condiciones');
                return;
            }

            // Validar campos
            const cardNumber = document.getElementById('card-number').value.replace(/\s/g, '');
            const expMonth = document.getElementById('exp-month').value;
            const expYear = document.getElementById('exp-year').value;
            const cvv = document.getElementById('cvv').value;
            const email = document.getElementById('card-email').value;

            if (!cardNumber || !expMonth || !expYear || !cvv || !email) {
                alert('Por favor completa todos los campos de la tarjeta');
                return;
            }

            // Deshabilitar botón
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';

            // Crear token con Culqi
            Culqi.settings({
                title: 'PremiumNews',
                currency: 'PEN',
                amount: Math.round((document.querySelector('input[name="periodicidad"]:checked').value === 'mensual' ? precioMensual : precioAnual) * 100)
            });

            Culqi.createToken();
        });

        // Callback de Culqi
        function culqi() {
            if (Culqi.token) {
                // Token creado exitosamente
                document.getElementById('culqi_token').value = Culqi.token.id;
                document.getElementById('payment-form').submit();
            } else {
                // Error
                console.error('Error Culqi:', Culqi.error);
                alert('Error al procesar el pago: ' + Culqi.error.user_message);
                
                // Rehabilitar botón
                const btnPagar = document.getElementById('btn-pagar');
                btnPagar.disabled = false;
                btnPagar.innerHTML = '<i class="fas fa-lock"></i> Pagar S/. <span id="btn-amount">' + precioMensual.toFixed(2) + '</span>';
            }
        }

        // Datos de prueba para desarrollo
        <?php if (ENVIRONMENT === 'development'): ?>
        console.log('MODO DESARROLLO - Datos de prueba:');
        console.log('Tarjeta: 4111 1111 1111 1111');
        console.log('Fecha: 09/2025');
        console.log('CVV: 123');
        <?php endif; ?>
    </script>

</body>
</html>

@extends('layouts.template')
@section('pretittle', 'Vista general')
@section('tittle', 'CONTRASEÑA')
@section('scripts')
    <script src="{{ asset('js/index.js') }}" type="text/javascript"></script>
    <script>
        function togglePasswordVisibility(inputId, toggleButton) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';
            toggleButton.textContent = isPassword ? 'Ocultar' : 'Mostrar';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');
            const lengthRequirement = document.getElementById('length');
            const uppercaseRequirement = document.getElementById('uppercase');
            const lowercaseRequirement = document.getElementById('lowercase');
            const specialCharRequirement = document.getElementById('special_char');
            const numberRequirement = document.getElementById('number');
            const matchRequirement = document.getElementById('match');
            const submitButton = document.getElementById('submit_button');

            function updateRequirementStatus(element, condition) {
                const icon = element.querySelector('.icon');
                const text = element.querySelector('.requirement-text');

                if (condition) {
                    icon.classList.remove('text-danger');
                    icon.classList.add('text-success');
                    icon.innerHTML = '✔';

                    text.classList.remove('text-danger');
                    text.classList.add('text-success');
                    text.innerHTML = `<strong>${text.innerHTML}</strong>`;
                } else {
                    icon.classList.remove('text-success');
                    icon.classList.add('text-danger');
                    icon.innerHTML = '✘';

                    text.classList.remove('text-success');
                    text.classList.add('text-danger');
                    text.innerHTML = text.innerHTML.replace(/<\/?strong>/g, '');
                }
            }

            function validatePassword() {
                const password = passwordInput.value;

                const lengthValid = password.length >= 8 && password.length <= 16;
                const uppercaseValid = /[A-Z]/.test(password);
                const lowercaseValid = /[a-z]/.test(password);
                const specialCharValid = /[^A-Za-z0-9]/.test(password);
                const numberValid = /\d/.test(password);
                const matchValid = password === confirmPasswordInput.value && password.length > 0;

                updateRequirementStatus(lengthRequirement, lengthValid);
                updateRequirementStatus(uppercaseRequirement, uppercaseValid);
                updateRequirementStatus(lowercaseRequirement, lowercaseValid);
                updateRequirementStatus(specialCharRequirement, specialCharValid);
                updateRequirementStatus(numberRequirement, numberValid);
                updateRequirementStatus(matchRequirement, matchValid);

                // Habilitar o deshabilitar el botón según los criterios
                submitButton.disabled = !(lengthValid && uppercaseValid && lowercaseValid && specialCharValid && numberValid && matchValid);
            }

            // Validar mientras el usuario escribe
            passwordInput.addEventListener('input', validatePassword);
            confirmPasswordInput.addEventListener('input', validatePassword);

            // Envío del formulario con AJAX
            $('#password-form').on('submit', function (e) {
                e.preventDefault(); // Evita el envío estándar

                const _data = $(this).serialize();
                const url = $(this).attr('action');
                LoadingAlert();

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: _data,
                    async: true,
                    success: function (response) {
                        Alerts.close();
                        Swal.fire({
                            title: '¡Bien hecho!',
                            text: '¡Tu contraseña ha sido cambiada exitosamente!',
                            icon: 'success'
                        });
                       window.location.href = "{{ route('proyectos') }}";

                    },
                    error: function (error) {
                        Alerts.close();

                        Swal.fire({
                            title: '¡Error!',
                            text: '¡Existe un problema al cambiar tu contraseña!',
                            icon: 'error'
                        });

                    }
                });

            });
        });

    </script>
@endsection
@section('content')
    <div class="col-12">
        <form id="password-form" action="{{ route('change-pass') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Cambiar contraseña</h3>
                    <button id="submit_button" type="submit" class="btn btn-primary" disabled>Cambiar contraseña</button>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="password">Nueva contraseña</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                                    onclick="togglePasswordVisibility('password', this)">Mostrar</button>
                        </div>
                    </div>
                </br>
                    <div class="form-group">
                        <label for="confirm_password">Confirmar contraseña</label>
                        <div class="input-group">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary" id="toggleConfirmPassword"
                                    onclick="togglePasswordVisibility('confirm_password', this)">Mostrar</button>
                        </div>
                    </div>
                    <!-- Validaciones en tiempo real -->
                    <div id="password-requirements" class="mt-3">
                        <p class="text-muted">Tu contraseña debe cumplir con los siguientes requisitos:</p>

                        <div id="length" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Entre 8 y 16 caracteres</span>
                        </div>

                        <div id="uppercase" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Al menos una letra mayúscula</span>
                        </div>

                        <div id="lowercase" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Al menos una letra minúscula</span>
                        </div>

                        <div id="special_char" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Al menos un carácter especial</span>
                        </div>

                        <div id="number" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Al menos un número</span>
                        </div>

                        <div id="match" class="requirement d-flex align-items-center mb-2">
                            <span class="icon text-danger me-2">✘</span>
                            <span class="requirement-text text-danger">Las contraseñas deben coincidir</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

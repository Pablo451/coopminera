<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>COOP. MINERA ROSARIO</title>
    <!-- Los assets apuntan ahora a la carpeta pública de Laravel de forma segura -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('assets/icons/favicon.ico') }}" type="image/x-icon">
</head>
<body>
   
    <header>
        <h1>COOP. MINERA ROSARIO</h1>
        <p class="ubicacion">
            Ubicado en el departamento de La Paz, Provincia Larecaja, sector Mapiri
            <a href="https://www.google.com/maps/@-15.2972959,-68.2048815,448m/data=!3m1!1e3?entry=ttu&g_ep=EgoyMDI2MDkzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">Ver en Google Maps</a>
        </p>
    </header>

    <nav>
        <ul>
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#capturas">Capturas</a></li>
            <li><a href="#puestos">Puestos de Trabajo</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
    </nav>

    <main>
        <!-- Mensajes de Estado con Protección XSS Integrada -->
        @if(session('success'))
            <div style="background-color: #4CAF50; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background-color: #ff6b6b; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section id="inicio">
            <h2>Presentación</h2>
            <p>Bienvenidos a la Cooperativa Minera Rosario. Somos una empresa dedicada a la actividad minera en la región de Mapiri, comprometidos con el desarrollo sostenible y el bienestar de nuestra comunidad.</p>
        </section>

        <section id="capturas">
            <h2>Capturas</h2>
            <p>Galería de imágenes de nuestras instalaciones y operaciones:</p>
            <div class="galeria">
                <div class="imagen-item"><img src="{{ asset('assets/images/A.jpg') }}" alt="Instalaciones"><p>Instalaciones principales</p></div>
                <div class="imagen-item"><img src="{{ asset('assets/images/B.jpeg') }}" alt="Operaciones"><p>Operaciones mineras</p></div>
                <div class="imagen-item"><img src="{{ asset('assets/images/C.jpg') }}" alt="Equipos"><p>Equipos y maquinaria</p></div>
                <div class="imagen-item"><img src="{{ asset('assets/images/D.jpg') }}" alt="Personal"><p>Nuestro equipo de trabajo</p></div>
                <div class="imagen-item"><img src="{{ asset('assets/images/E.jpg') }}" alt="Panorámica"><p>Panorámica de la zona</p></div>
            </div>
        </section>

        <section id="puestos">
            <h2>Puestos de Trabajo</h2>
            <div class="puestos-container">
                <div class="puesto-card">
                    <div class="puesto-icon">👷</div>
                    <h3>Personal de Apoyo</h3>
                    <p>Personal encargado de brindar asistencia en diversas áreas operativas, garantizando el flujo eficiente de las actividades diarias.</p>
                    <ul>
                        <li>✓ Asistencia en tareas operativas</li>
                        <li>✓ Mantenimiento básico</li>
                        <li>✓ Apoyo logístico</li>
                    </ul>
                </div>

                <div class="puesto-card">
                    <div class="puesto-icon">🚛</div>
                    <h3>Volquetero</h3>
                    <p>Operador especializado en la conducción de volquetes para el transporte de material mineral y residuos dentro de la mina.</p>
                    <ul>
                        <li>✓ Transporte de material</li>
                        <li>✓ Mantenimiento del vehículo</li>
                        <li>✓ Seguridad vial</li>
                    </ul>
                </div>

                <div class="puesto-card">
                    <div class="puesto-icon">💧</div>
                    <h3>Bombero</h3>
                    <p>Operador especializado en el manejo de sistemas de bombeo para el control y extracción de agua en las operaciones mineras subterráneas y a cielo abierto.</p>
                    <ul>
                        <li>✓ Operación de bombas de desagüe</li>
                        <li>✓ Control de niveles de agua</li>
                        <li>✓ Mantenimiento de equipos de bombeo</li>
                        <li>✓ Prevención de inundaciones</li>
                    </ul>
                </div>

                <div class="puesto-card">
                    <div class="puesto-icon">⚙️</div>
                    <h3>Operador</h3>
                    <p>Técnico especializado en la operación de maquinaria pesada y equipos mineros para la extracción y procesamiento de minerales.</p>
                    <ul>
                        <li>✓ Operación de maquinaria</li>
                        <li>✓ Control de procesos</li>
                        <li>✓ Mantenimiento preventivo</li>
                    </ul>
                </div>

                <div class="puesto-card">
                    <div class="puesto-icon">🚜</div>
                    <h3>Palero</h3>
                    <p>Operador especializado en maquinaria pesada como palas mecánicas, bulldozers y excavadoras para movimiento de tierra y material mineral.</p>
                    <ul>
                        <li>✓ Operación de pala mecánica y bulldozer</li>
                        <li>✓ Movimiento de tierra y material mineral</li>
                        <li>✓ Mantenimiento básico de maquinaria</li>
                        <li>✓ Nivelación y preparación de terrenos</li>
                    </ul>
                </div>

                <div class="puesto-card">
                    <div class="puesto-icon">🌙</div>
                    <h3>Sereno</h3>
                    <p>Guardia de seguridad encargado de la vigilancia y protección de las instalaciones durante el turno nocturno.</p>
                    <ul>
                        <li>✓ Vigilancia nocturna</li>
                        <li>✓ Control de acceso</li>
                        <li>✓ Seguridad patrimonial</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="contacto">
            <h2>Contactos</h2>
            <p>Teléfono: 74159125<br>Email: www.pabloangel451@gmail.com</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 COOP. MINERA ROSARIO</p>
    </footer>

    <button id="btnSolicitud" class="btn-flotante">📄 Solicita empleo</button>

    <div id="modalFormulario" class="modal">
        <div class="modal-contenido">
            <span class="cerrar-modal">&times;</span>
            <h2>Solicitud de Empleo</h2>
            <p>Complete el formulario para postular a un puesto de trabajo</p>
            
            <!-- Cambiamos la acción para que apunte de forma segura al controlador de Laravel -->
            <form id="formEmpleo" action="{{ route('solicitudes.store') }}" method="POST">
                <!-- BUENA PRÁCTICA CRÍTICA: Token de protección contra ataques CSRF -->
                @csrf 

                <div class="campo-form">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required placeholder="Ej: Juan Pérez">
                </div>

                <div class="campo-form">
                    <label for="carnet">Carnet de Identidad:</label>
                    <input type="text" id="carnet" name="carnet" value="{{ old('carnet') }}" required placeholder="Ej: 1234567">
                </div>

                <div class="campo-form">
                    <label for="celular">Número de Celular:</label>
                    <input type="tel" id="celular" name="celular" value="{{ old('celular') }}" required placeholder="Ej: 74159125">
                </div>

                <div class="campo-form">
                    <label for="edad">Edad:</label>
                    <input type="number" id="edad" name="edad" value="{{ old('edad') }}" required min="18" max="65" placeholder="Debe ser mayor de 18 años">
                </div>

                <div class="campo-form">
                    <label for="puesto">Puesto al que postula:</label>
                    <select id="puesto" name="puesto" required>
                        <option value="">Seleccione un puesto...</option>
                        <option value="Personal de Apoyo" {{ old('puesto') == 'Personal de Apoyo' ? 'selected' : '' }}>Personal de Apoyo</option>
                        <option value="Volquetero" {{ old('puesto') == 'Volquetero' ? 'selected' : '' }}>Volquetero</option>
                        <option value="Bombero" {{ old('puesto') == 'Bombero' ? 'selected' : '' }}>Bombero</option>
                        <option value="Operador" {{ old('puesto') == 'Operador' ? 'selected' : '' }}>Operador</option>
                        <option value="Palero" {{ old('puesto') == 'Palero' ? 'selected' : '' }}>Palero</option>
                        <option value="Sereno" {{ old('puesto') == 'Sereno' ? 'selected' : '' }}>Sereno</option>
                    </select>
                </div>

                <div class="campo-form">
                    <label for="experiencia">Describa su experiencia:</label>
                    <textarea id="experiencia" name="experiencia" rows="4" required placeholder="Cuéntenos sobre su experiencia laboral...">{{ old('experiencia') }}</textarea>
                </div>

                <button type="submit" class="btn-enviar">Enviar Solicitud</button>
            </form>
        </div>
    </div>

    <!-- Modificaremos el comportamiento de tu script para la apertura del modal -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>

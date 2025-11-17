<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sondeo Merrell</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Boostrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Estilos --}}
    <link rel="stylesheet" href="{{ asset('css/merrel.css') }}">
</head>

<body>
    <div class="main-content container d-flex flex-column justify-content-center align-items-center">
        <!-- Encabezado fijo -->
        <div class="text-center w-100 mb-4">
            <img src="{{ asset('imagenes/adoc.png') }}" alt="Logo Merrell" class="logo-header">
            <h2 class="mt-3">Sondeo de mercado sobre el conocimiento y<br>consideración de marcas</h2>
        </div>
        {{-- Vista 1: Bienvenida --}}
        <div class="form-section active text-center w-100" id="form-vista-1">
            <p class="mt-2">
                Tu opinión es muy valiosa para nosotros.<br>
                A continuación, te tomará solo unos<br>
                minutos completar este breve sondeo sobre<br>
                el conocimiento de nuestras marcas.
            </p>
            <button class="btn btn-warning mt-3" onclick="mostrarVista(2)">Empezar</button>
        </div>
        {{-- Vista 2: Datos --}}
        <div class="form-section text-center w-100" id="form-vista-2">
            <p>Por favor, completa los siguientes datos:</p>

            <div class="form-group mb-2">
                <label for="pais">País *</label>
                <select id="pais" class="form-control" required>
                    <option value="">Seleccione un país</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Guatemala">Guatemala</option>
                    <option value="Costa Rica">Costa Rica</option>
                    <option value="Panamá">Panamá</option>
                </select>
            </div>

            <div class="form-group mb-2">
                <label for="ciudad">Departamento *</label>
                <select id="ciudad" class="form-control" required>
                    <option value="">Seleccione un departamento</option>
                </select>
            </div>

            <div class="form-group mb-2">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" class="form-control" required>
            </div>

            <div class="form-group mb-2">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" class="form-control">
            </div>

            <button class="btn btn-warning mt-3" onclick="validarDatosInicialesYContinuar()">Continuar</button>
        </div>


        <!-- Vista 3: Awareness -->
        <div class="form-section text-center w-100" id="form-vista-3">
            <h2 class="mb-3">¿Ha visto o escuchado sobre la marca Merrell?</h2>
            <div class="rating-group mb-3 yesno-group" id="yesno-options">
                <button type="button" class="rating-btn yesno-btn" data-value="Sí" id="btn-si">Sí</button>
                <button type="button" class="rating-btn yesno-btn" data-value="No" id="btn-no">No</button>
            </div>
        </div>

        <!-- Vista 4: Gustó el producto -->
        <div class="form-section text-center w-100" id="form-vista-4">
            <h2 class="mb-3">¿Qué fue lo que le gustó del producto Merrell?</h2>
            <div class="rating-group mb-3" id="gusto-options">
                <button type="button" class="rating-btn" data-value="Precio">Precio</button>
                <button type="button" class="rating-btn" data-value="Color">Color</button>
                <button type="button" class="rating-btn" data-value="Estilo">Estilo</button>
                <button type="button" class="rating-btn" data-value="Versatilidad">Versatilidad</button>
                <button type="button" class="rating-btn" data-value="Comodidad">Comodidad</button>
                <button type="button" class="rating-btn" data-value="Otro" id="gusto-otro-btn">Otro</button>
            </div>
            <div id="campo-otro-gusto" class="mb-3 d-none">
                <label for="otro_gusto" class="form-label">Por favor, especifique:</label>
                <input type="text" class="form-control" id="otro_gusto" name="otro_gusto">
            </div>
            <button class="btn btn-warning mt-4" onclick="guardarGustoYContinuar()">Continuar</button>
        </div>

        <!-- Vista 5: No gustó el producto -->
        <div class="form-section text-center w-100" id="form-vista-5">
            <h2 class="mb-3">¿Qué fue lo que no le gustó del producto Merrell?</h2>
            <div class="rating-group mb-3" id="no-gusto-options">
                <button type="button" class="rating-btn" data-value="Precio">Precio</button>
                <button type="button" class="rating-btn" data-value="Color">Color</button>
                <button type="button" class="rating-btn" data-value="Estilo">Estilo</button>
                <button type="button" class="rating-btn" data-value="Versatilidad">Versatilidad</button>
                <button type="button" class="rating-btn" data-value="Comodidad">Comodidad</button>
                <button type="button" class="rating-btn" data-value="Otro" id="no-gusto-otro-btn">Otro</button>
            </div>
            <div id="campo-otro-no-gusto" class="mb-3 d-none">
                <label for="otro_no_gusto" class="form-label">Por favor, especifique:</label>
                <input type="text" class="form-control" id="otro_no_gusto" name="otro_no_gusto">
            </div>
            <button class="btn btn-warning mt-4" onclick="guardarNoGustoYContinuar()">Continuar</button>
        </div>

        <!-- Vista 6: Visualización del producto -->
        <div class="form-section text-center w-100" id="form-vista-6">
            <h2 class="mb-3">¿Observó productos de la marca Merrell en su última visita?</h2>
            <div class="rating-group mb-3 yesno-group">
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('visualizo_producto', 'Sí'); mostrarVista(7)">Sí</button>
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('visualizo_producto', 'No'); mostrarVista(7)">No</button>
            </div>
        </div>

        <!-- Vista 7: Ofrecimiento -->
        <div class="form-section text-center w-100" id="form-vista-7">
            <h2 class="mb-3">¿Algún ejecutivo le ofreció productos Merrell durante su visita?</h2>
            <div class="rating-group mb-3 yesno-group">
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('ofrecimiento', 'Sí'); mostrarVista(8)">Sí</button>
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('ofrecimiento', 'No'); mostrarVista(8)">No</button>
            </div>
        </div>

        {{-- Vista 8: Publicidad --}}
        <div class="form-section text-center w-100" id="form-vista-8">
            <h2 class="mb-4">¿Ha visto publicidad de la marca Merrell?</h2>
            <div class="rating-group mb-3 yesno-group">
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('publicidad', 'Sí'); mostrarVista(9)">Sí</button>
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('publicidad', 'No'); mostrarVista(11)">No</button>
            </div>
        </div>


        {{-- Vista 9: Medio --}}
        <div class="form-section text-center w-100" id="form-vista-9">
            <h2 class="mb-4">¿En dónde la vio?</h2>
            <div class="rating-group mb-3" id="donde-vio-options">
                <button type="button" class="rating-btn" data-value="Redes Sociales">Redes Sociales</button>
                <button type="button" class="rating-btn" data-value="Centros Comerciales">Centros Comerciales</button>
                <button type="button" class="rating-btn" data-value="Rótulos en vía Pública">Rótulos en vía Pública</button>
                <button type="button" class="rating-btn" data-value="E-mail">E-mail</button>
                <button type="button" class="rating-btn" data-value="YouTube">YouTube</button>
                <button type="button" class="rating-btn" data-value="Otro">Otro</button>
            </div>
            <div id="campo-otro-donde-vio" class="mb-3 d-none">
                <label for="otro_donde_vio" class="form-label">Por favor, especifique:</label>
                <input type="text" class="form-control" id="otro_donde_vio" name="otro_donde_vio">
            </div>
            <button class="btn btn-warning mt-4" onclick="guardarDondeVioYContinuar()">Continuar</button>
        </div>

        {{-- Vista 10: info --}}
        <div class="form-section text-center w-100" id="form-vista-10">
            <h2 class="mb-4">¿Le gustaría recibir información de nuevas colecciones y precios de esta marca?</h2>
            <div class="rating-group mb-3 yesno-group">
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('quiere_info', 'Sí'); mostrarVista(12)">Sí</button>
                <button type="button" class="rating-btn yesno-btn" onclick="registrarRespuesta('quiere_info', 'No'); mostrarVista(13)">No</button>
            </div>
        </div>

        {{-- Vista 11:  correo--}}
        <div class="form-section text-center w-100" id="form-vista-11">
            <h2 class="mb-3">Favor indícanos el correo donde desea recibir información:</h2>
            <div class="mb-3">
                <input type="email" id="correo_info" class="form-control" placeholder="ejemplo@correo.com">
            </div>
            <button class="btn btn-warning" onclick="registrarCorreoInfoYContinuar(12)">Continuar</button>
        </div>


        {{-- Vista 12: Agradecimiento y link por país--}}
        <div class="form-section text-center w-100" id="form-vista-12">
            <h2 class="mb-4" style=" font-weight: bold;">¡Gracias por tu tiempo!</h2>
            <p>
                Para conocer más sobre Merrell,<br>
                puedes visitar el siguiente enlace:
            </p>
            <a id="link-merrell-final-12" href="#" target="_blank" class="btn btn-merrell mb-3">Conoce Merrell</a><br>
            <label for="comentarios" class="form-label">Puedes agregar aquí cualquier otro comentario:</label>
            <textarea id="comentarios" class="form-control mb-3" placeholder="Escribe tu comentario aquí..." rows="3"></textarea>

            <button class="btn btn-success" onclick="enviarRespuestas()">Finalizar</button>
        </div>

        {{-- Vista 13: Link por país y publicidad app--}}
        <div class="form-section text-center w-100" id="form-vista-13">
            <h2 class="mb-4" style="color: #000000ff; font-weight: bold; font-size: 2em;">¡Gracias por tu tiempo!</h2>
            <p style="font-size: 1.2em; color: #333; margin-bottom: 0.5em;">
                Para conocer más sobre Merrell,<br>
                puedes visitar el siguiente enlace:
            </p>
            <a id="link-merrell-final-13" href="#" target="_blank" class="btn btn-merrell mb-3">Conoce Merrell</a>
            <!-- Descuento llamativo -->
            <div class="descuento-box mb-4 p-4" style=" border-radius: 12px; box-shadow: 0 2px 8px rgba(255,193,7,0.12);">
                <h3 style="font-weight: bold;">¡Obtén un 15% de descuento!</h3>
                <p style="font-size: 1.2em; color: #333; margin-bottom: 0.5em;">Usa el código <span style="background: #ffc107; color: #fff; padding: 0.2em 0.6em; border-radius: 6px; font-weight: bold; letter-spacing: 1px;">ENCSAC27</span> en tu próxima compra. <br>
                Aplicable en todas nuestras tiendas.
                </p>
                <p style="font-size: 1em; font-weight: 500;">¡Solo hasta el <b>30 de septiembre de 2025</b>!</p>
            </div>
            <!-- Banner Merrell + apps -->
            <div class="banner-wrapper text-center my-4">
                <a href="https://puntosadoc.com/" target="_blank">
                    <img src="https://sf-asset-manager.s3.amazonaws.com/97768/247/2822.jpg"
                        alt="Banner Merrell"
                        class="img-fluid banner-img mb-3">
                </a>

                <p class="fw-bold fs-4 mb-3" style="font-family: 'Century Gothic', sans-serif; color: #000;">
                    DESCARGA AQUÍ LA APP:
                </p>

                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="https://apps.apple.com/us/app/puntos-adoc/id1636628003" target="_blank">
                        <img src="https://s3.amazonaws.com/sf-email-builder/97768%2F5166%2FApple+Store.png"
                            alt="App Store"
                            class="store-badge">
                    </a>
                    <a href="https://play.google.com/store/apps/details?id=com.intelik.appadoc" target="_blank">
                        <img src="https://s3.amazonaws.com/sf-email-builder/97768%2F5166%2Fgoogle+Playstore.png"
                            alt="Google Play"
                            class="store-badge">
                    </a>
                </div>
            </div>

        </div>

        {{-- Scripts --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('js/departamentos.js') }}"></script>
        <script src="{{ asset('js/merrel.js') }}"></script>
    </div>
</body>
<footer class="footer-banner">
    <img src="{{ asset('imagenes/banner.png') }}" alt="logos" id="logos" class="logo-banner">
</footer>

</html>
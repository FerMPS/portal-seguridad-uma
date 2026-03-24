<?php
// Configuración del archivo de tickets
$archivoTickets = 'tickets.txt';

// Si el archivo no existe, lo creamos vacío
if (!file_exists($archivoTickets)) {
    file_put_contents($archivoTickets, "");
}

// Lógica para procesar la petición de validación/registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['accion']) && $_GET['accion'] === 'registrar_ticket') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);

    $carnetNuevo = strtoupper(trim($input['carnet']));
    $idNuevo = $input['caseId'];

    // Leer todos los tickets actuales
    $contenido = file_get_contents($archivoTickets);
    $lineas = explode("\n", trim($contenido));

    $carnetExiste = false;
    $idExiste = false;

    foreach ($lineas as $linea) {
        if (empty($linea)) continue;
        list($idExistente, $carnetExistente) = explode(",", $linea);
        if ($carnetExistente === $carnetNuevo) $carnetExiste = true;
        if ($idExistente == $idNuevo) $idExiste = true;
    }

    if ($carnetExiste) {
        echo json_encode(['status' => 'error', 'message' => 'Ya existe un ticket generado para este carnet.']);
        exit;
    }

    if ($idExiste) {
        // Si por azar el ID se repite, pedimos que intente de nuevo
        echo json_encode(['status' => 'error', 'message' => 'Error de sistema: ID duplicado. Intente de nuevo.']);
        exit;
    }

    // Guardar en el archivo: ID,Carnet
    file_put_contents($archivoTickets, $idNuevo . "," . $carnetNuevo . PHP_EOL, FILE_APPEND);

    echo json_encode(['status' => 'success']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguridad IT - UMA Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        @media (min-height: 800px) and (min-width: 768px) {
            body {
                overflow: hidden;
            }
        }
    </style>
</head>

<body class="bg-gray-100 font-sans text-gray-900 min-h-screen flex items-center justify-center p-4" x-data="triageLogic()">

    <div class="max-w-7xl w-full bg-white shadow-2xl rounded-2xl border-t-[12px] border-red-600 overflow-hidden" x-show="!modalAbierto">
        <div class="p-6 md:p-14 text-center">
            <div class="flex justify-center mb-8 md:mb-10">
                <img src="logo_uma.png" alt="Logo Universidad" class="h-auto max-w-[280px] md:max-w-[380px] object-contain">
            </div>

            <h1 class="text-2xl md:text-5xl font-black text-gray-900 leading-tight mb-8 md:mb-14 uppercase">
                ¿Recibiste un correo extraño? <br class="hidden md:block">
                <span class="text-red-600 tracking-tight">Identifícalo y repórtalo en segundos</span>
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 items-stretch text-left">
                <div class="space-y-6 md:space-y-10 md:border-r-2 md:border-gray-100 md:pr-10">
                    <div class="flex gap-4 md:gap-6 items-center">
                        <span class="bg-red-600 text-white font-black rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center flex-shrink-0 text-lg md:text-xl shadow-lg">1</span>
                        <p class="text-lg md:text-2xl text-gray-800 leading-tight"><strong>¡No interactúes!</strong> No respondas, no hagas clic y no descargues archivos.</p>
                    </div>
                    <div class="flex gap-4 md:gap-6 items-center">
                        <span class="bg-red-600 text-white font-black rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center flex-shrink-0 text-lg md:text-xl shadow-lg">2</span>
                        <p class="text-lg md:text-2xl text-gray-800 leading-tight"><strong>Usa "Reportar mensaje"</strong> en Gmail. El correo se borrará y se enviará a seguridad.</p>
                    </div>
                    <div class="flex gap-4 md:gap-6 items-center">
                        <span class="bg-red-600 text-white font-black rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center flex-shrink-0 text-lg md:text-xl shadow-lg">3</span>
                        <p class="text-lg md:text-2xl text-gray-800 leading-tight"><strong>¡Limpieza!</strong> Si el equipo está lento, desconecta el cable o apaga el Wi-Fi.</p>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 md:p-10 rounded-2xl flex flex-col justify-between border border-gray-200 shadow-inner mt-4 md:mt-0">
                    <div class="mb-6 md:mb-8">
                        <h3 class="font-black text-gray-900 text-xl md:text-2xl mb-4 uppercase">¿Tienes un antivirus? ¡Úsalo!</h3>
                        <p class="text-gray-600 text-base md:text-lg leading-relaxed italic">Ejecuta un análisis completo para verificar tu equipo y asegurar que estás fuera de peligro inmediato.</p>
                    </div>
                    <div class="mt-auto">
                        <button @click="abrirTriage()" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 md:py-6 px-8 rounded-xl shadow-xl transition-all hover:scale-[1.02] active:scale-95 text-lg md:text-xl uppercase tracking-widest border-b-4 border-red-800">
                            Solicitar ayuda técnica
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fixed inset-0 bg-black/80 flex items-center justify-center p-2 md:p-4 z-50" x-show="modalAbierto" x-cloak x-transition>
        <div class="bg-white max-w-2xl w-full rounded-3xl overflow-y-auto max-h-[95vh] shadow-2xl border-t-8 border-red-600 relative">

            <button @click="cerrarTodo()" class="absolute top-2 right-4 md:top-4 md:right-6 text-gray-400 hover:text-red-600 text-3xl font-black transition">×</button>

            <div class="p-6 md:p-10">
                <div x-show="paso === 'verificacion'">
                    <h2 class="text-2xl md:text-3xl font-black mb-6 text-gray-900 uppercase">Validación de Seguridad</h2>
                    <div class="space-y-4 md:space-y-6">
                        <label class="flex items-center space-x-4 p-4 border-2 rounded-xl cursor-pointer hover:bg-gray-50 transition" :class="interactuo ? 'border-red-600 bg-red-50' : 'border-gray-200'">
                            <input type="checkbox" x-model="interactuo" class="w-6 h-6 accent-red-600">
                            <span class="text-base md:text-lg font-bold">Hice clic en enlaces o descargue archivos adjuntos</span>
                        </label>
                        <label class="flex items-center space-x-4 p-4 border-2 rounded-xl cursor-pointer hover:bg-gray-50 transition" :class="reporto ? 'border-green-600 bg-green-50' : 'border-gray-200'">
                            <input type="checkbox" x-model="reporto" class="w-6 h-6 accent-green-600">
                            <span class="text-base md:text-lg font-bold">He reportado el correo</span>
                        </label>
                    </div>
                    <button @click="procesarVerificacion()" class="mt-8 md:mt-10 w-full bg-gray-900 text-white font-black py-4 rounded-xl uppercase tracking-widest hover:bg-black transition shadow-lg">Siguiente</button>
                </div>

                <div x-show="paso === 'todo-bien'" class="text-center">
                    <div class="text-5xl md:text-6xl mb-6 text-green-500">✅</div>
                    <h2 class="text-2xl md:text-3xl font-black mb-4 uppercase">Riesgo Mínimo</h2>
                    <p class="text-gray-600 text-base md:text-lg mb-8">Al no interactuar, su equipo está seguro. ¿Desea un análisis preventivo?</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button @click="paso = 'oficina'" class="bg-red-600 text-white font-bold py-4 rounded-xl uppercase">SÍ, SOLICITAR</button>
                        <button @click="cerrarTodo()" class="bg-gray-200 text-gray-800 font-bold py-4 rounded-xl uppercase">NO, FINALIZAR</button>
                    </div>
                </div>

                <div x-show="paso === 'oficina'" class="text-center">
                    <template x-if="interactuo || !reporto">
                        <div class="bg-red-50 border-l-8 border-red-600 p-4 mb-6 text-left rounded-r-xl">
                            <h2 class="text-lg font-black uppercase text-red-700 italic">⚠️ Riesgo Detectado</h2>
                            <p class="text-xs md:text-sm text-gray-800 font-bold">Se requiere validación técnica.</p>
                        </div>
                    </template>
                    <h2 class="text-2xl md:text-3xl font-black mb-6 uppercase text-gray-900">¿Puede venir a la oficina?</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button @click="paso = 'validar-carnet'; modoSeleccionado = 'oficina-presencial'" class="border-2 border-red-600 text-red-600 font-black py-4 rounded-xl hover:bg-red-50 uppercase tracking-widest">SÍ, IRÉ A OFICINA</button>
                        <button @click="paso = 'metodo-remoto'" class="bg-gray-900 text-white font-black py-4 rounded-xl uppercase tracking-widest">NO, PREFIERO REMOTO</button>
                    </div>
                </div>

                <div x-show="paso === 'metodo-remoto'">
                    <h2 class="text-2xl md:text-3xl font-black mb-6 uppercase text-gray-900 text-center">Elija un método</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button @click="paso = 'validar-carnet'; modoSeleccionado = 'llamada'" class="bg-zinc-800 hover:bg-black text-white font-black py-6 md:py-8 rounded-2xl flex flex-col items-center transition shadow-lg">
                            <span class="text-3xl md:text-4xl mb-2">📞</span>
                            <span class="uppercase text-xs md:text-sm tracking-widest">POR LLAMADA</span>
                        </button>
                        <button @click="paso = 'validar-carnet'; modoSeleccionado = 'chat'" class="bg-zinc-800 hover:bg-black text-white font-black py-6 md:py-8 rounded-2xl flex flex-col items-center transition shadow-lg">
                            <span class="text-3xl md:text-4xl mb-2">💬</span>
                            <span class="uppercase text-xs md:text-sm tracking-widest">POR CHAT</span>
                        </button>
                    </div>
                </div>

                <div x-show="paso === 'validar-carnet'">
                    <h2 class="text-2xl md:text-3xl font-black mb-4 uppercase text-gray-900">Validación</h2>
                    <p class="text-gray-500 text-xs mb-6 uppercase font-bold italic border-b pb-2 text-red-600">Protocolo de Emergencia IT</p>
                    <div class="bg-gray-50 p-4 md:p-6 rounded-xl border border-gray-200 mb-8">
                        <label class="block text-gray-700 font-black mb-2 uppercase text-[10px] tracking-[0.2em]">Carnet Universitario</label>
                        <input type="text" x-model="carnet" placeholder="Ej: AB123456789"
                            class="w-full p-3 md:p-4 text-xl md:text-2xl font-mono border-4 rounded-xl focus:outline-none uppercase"
                            :class="carnetValido === false ? 'border-red-600 bg-red-50' : 'border-gray-300 focus:border-gray-900'">
                        <p x-show="carnetValido === false" class="text-red-600 text-[10px] font-black mt-2 uppercase italic">ERROR: Formato incorrecto</p>
                    </div>
                    <button @click="validarYFinalizar()" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-4 rounded-2xl uppercase shadow-xl transition-all">Generar ID</button>
                </div>

                <div x-show="paso.startsWith('resultado')" class="text-center">
                    <div class="bg-gray-900 text-white p-6 md:p-10 rounded-3xl shadow-2xl relative overflow-hidden border-t-8 border-red-600">
                        <h2 class="text-xl md:text-2xl font-black mb-2 uppercase tracking-tight"
                            x-text="paso === 'resultado-llamada' ? 'Llamada Programada' : (paso === 'resultado-chat' ? 'Chat de Soporte' : 'Cita en Oficina')"></h2>
                        <div class="bg-white/10 py-6 md:py-8 px-4 rounded-3xl border border-white/20 mb-6 md:mb-8">
                            <p class="text-[10px] text-gray-400 uppercase font-black mb-2 tracking-widest">ID DE VALIDACIÓN:</p>
                            <p class="text-4xl md:text-6xl font-mono font-black text-white tracking-widest" x-text="caseId"></p>
                        </div>
                        <div class="bg-red-900/30 p-4 rounded-xl mb-6 md:mb-8 border border-red-600/30">
                            <p class="text-[10px] md:text-xs leading-relaxed text-red-200 uppercase font-bold">
                                Muestre este ID y su carnet físico: <br>
                                <span class="text-lg md:text-xl text-white font-black" x-text="carnet"></span>
                            </p>
                        </div>
                        <button @click="cerrarTodo()" class="w-full bg-white text-gray-900 hover:bg-red-600 hover:text-white font-black py-4 rounded-2xl uppercase transition-all text-xs">Finalizar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function triageLogic() {
            return {
                modalAbierto: false,
                paso: 'verificacion',
                modoSeleccionado: '',
                interactuo: false,
                reporto: false,
                carnet: '',
                carnetValido: null,
                caseId: '',
                abrirTriage() {
                    this.modalAbierto = true;
                    this.paso = 'verificacion';
                    this.carnet = '';
                    this.carnetValido = null;
                    this.interactuo = false;
                    this.reporto = false;
                    this.modoSeleccionado = '';
                },
                procesarVerificacion() {
                    if (!this.interactuo && this.reporto) this.paso = 'todo-bien';
                    else this.paso = 'oficina';
                },
                async validarYFinalizar() {
                    const regex = /^[A-Za-z]{2}\d{9}$/;

                    if (!regex.test(this.carnet)) {
                        this.carnetValido = false;
                        return;
                    }

                    this.carnetValido = true;
                    const tempCaseId = Math.floor(100000 + Math.random() * 900000);

                    try {
                        const respuesta = await fetch('index.php?accion=registrar_ticket', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                carnet: this.carnet,
                                caseId: tempCaseId
                            })
                        });

                        const resultado = await respuesta.json();

                        if (resultado.status === 'success') {
                            this.caseId = tempCaseId;
                            if (this.modoSeleccionado === 'llamada') this.paso = 'resultado-llamada';
                            else if (this.modoSeleccionado === 'chat') this.paso = 'resultado-chat';
                            else this.paso = 'resultado-oficina';
                        } else {
                            alert(resultado.message);
                            this.carnetValido = false;
                        }
                    } catch (error) {
                        console.error("Error en el servidor:", error);
                        alert("Hubo un problema al conectar con el servidor de tickets.");
                    }
                },
                cerrarTodo() {
                    this.modalAbierto = false;
                }
            }
        }
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123) { // Bloquear F12
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) { // Bloquear Ctrl+Shift+I
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) { // Bloquear Ctrl+Shift+C
                return false;
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) { // Bloquear Ctrl+Shift+J
                return false;
            }
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) { // Bloquear Ctrl+U
                return false;
            }
        }
        console.log("%c¡ALERTA DE SEGURIDAD!", "color: red; font-size: 30px; font-weight: bold; -webkit-text-stroke: 1px black;");
        console.log("%cEste es un portal de seguridad de la UMA. Cualquier intento de inspección queda registrado.", "font-size: 16px; color: #fff;");
    </script>
</body>

</html>
<?php
session_start();
$archivoTickets = 'tickets.txt';
$password_correcta = "admin123";

// 1. Lógica de Autenticación
if (isset($_POST['password'])) {
    if ($_POST['password'] === $password_correcta) {
        $_SESSION['admin_auth'] = true;
    } else {
        $error = "Acceso denegado: Clave incorrecta";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: manager.php");
    exit;
}

// 2. Lógica de Borrado (API interna)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['accion']) && $_GET['accion'] === 'eliminar_ticket') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    $idEliminar = $input['id'];

    if (file_exists($archivoTickets)) {
        $lineas = file($archivoTickets, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $nuevasLineas = array_filter($lineas, function($linea) use ($idEliminar) {
            return strpos($linea, $idEliminar . ",") !== 0;
        });
        file_put_contents($archivoTickets, implode("\n", $nuevasLineas) . (empty($nuevasLineas) ? "" : "\n"));
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

if (!isset($_SESSION['admin_auth'])): ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-10 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] w-full max-w-md border-t-[12px] border-red-600">
        <div class="text-center mb-8">
            <img src="logo_uma.png" alt="Logo UMA" class="h-24 mx-auto mb-6 object-contain">
            <h2 class="text-3xl font-black uppercase tracking-tighter text-slate-800">Panel de Control</h2>
        </div>
        <form method="POST" class="space-y-6">
            <input type="password" name="password" placeholder="Contraseña Maestra" class="w-full p-5 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:border-red-600 outline-none text-center font-black text-xl">
            <?php if(isset($error)) echo "<p class='text-red-600 text-[10px] font-black uppercase text-center animate-bounce'>⚠️ $error</p>"; ?>
            <button class="w-full bg-red-600 text-white font-black py-5 rounded-2xl shadow-lg uppercase tracking-widest">Entrar</button>
        </form>
    </div>
</body>
</html>
<?php exit; endif;

// 3. Leer tickets para la vista
$tickets = [];
if (file_exists($archivoTickets)) {
    $lineas = file($archivoTickets, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        $datos = explode(",", $linea);
        if (count($datos) == 2) $tickets[] = ['id' => $datos[0], 'carnet' => $datos[1]];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Seguridad UMA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f8fafc] font-sans text-slate-900 min-h-screen" x-data="adminPanel()">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-10 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-8">
                <img src="logo_uma.png" alt="UMA" class="h-20 w-auto object-contain">
                <div class="h-12 w-[2px] bg-slate-200 hidden md:block"></div>
                <div>
                    <h1 class="text-3xl font-[1000] uppercase tracking-tight leading-none text-slate-800">
                        Admin <span class="text-red-600">Tickets</span>
                    </h1>
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">Centro de Operaciones IT</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button @click="window.location.reload()" class="bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white font-bold py-3 px-6 rounded-xl transition-all text-xs uppercase shadow-sm">🔄 Actualizar</button>
                <a href="?logout=1" class="bg-red-50 hover:bg-red-600 text-red-600 hover:text-white font-bold py-3 px-6 rounded-xl transition-all text-xs uppercase shadow-sm">Cerrar Sesión ➔</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6 md:p-10">
        <div class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                        <th class="p-6">ID Caso</th>
                        <th class="p-6">Carnet Usuario</th>
                        <th class="p-6 text-center">Acciones de Respuesta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="3" class="p-32 text-center text-slate-300 font-black uppercase text-3xl opacity-50">Sin tickets activos</td></tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                        <tr id="fila-<?php echo $t['id']; ?>" class="group hover:bg-slate-50/80 transition-all">
                            <td class="p-8">
                                <span class="bg-red-50 text-red-600 px-5 py-3 rounded-xl font-mono font-black text-2xl border border-red-100 shadow-sm">#<?php echo $t['id']; ?></span>
                            </td>
                            <td class="p-8"><p class="text-2xl font-black text-slate-700 uppercase tracking-tight"><?php echo $t['carnet']; ?></p></td>
                            <td class="p-8 text-center">
                                <div class="flex flex-wrap gap-2 justify-center">
                                    <button @click="procesarAccion('<?php echo $t['id']; ?>', 'Resuelto')" class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-black py-3 px-5 rounded-xl uppercase transition-all hover:-translate-y-1 shadow-lg shadow-emerald-100">Resuelto</button>
                                    <button @click="procesarAccion('<?php echo $t['id']; ?>', 'Escalar a Level 2')" class="bg-sky-500 hover:bg-sky-600 text-white text-[10px] font-black py-3 px-5 rounded-xl uppercase transition-all hover:-translate-y-1 shadow-lg shadow-sky-100">Level 2</button>
                                    <button @click="procesarAccion('<?php echo $t['id']; ?>', 'Escalar a Level 4')" class="bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-black py-3 px-5 rounded-xl uppercase transition-all hover:-translate-y-1 shadow-lg shadow-amber-100">Level 4</button>
                                    <button @click="procesarAccion('<?php echo $t['id']; ?>', 'Eliminar')" class="bg-slate-800 hover:bg-red-600 text-white text-[10px] font-black py-3 px-5 rounded-xl uppercase transition-all hover:-translate-y-1 shadow-lg">Eliminar</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        function adminPanel() {
            return {
                async procesarAccion(id, accion) {
                    if (confirm(`¿Estás seguro que deseas marcar como [${accion.toUpperCase()}] al ticket #${id}?.`)) {
                        try {
                            const response = await fetch('manager.php?accion=eliminar_ticket', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id: id })
                            });

                            const data = await response.json();
                            if (data.status === 'success') {
                                const fila = document.getElementById(`fila-${id}`);
                                fila.style.opacity = '0';
                                fila.style.transform = 'translateX(30px)';
                                setTimeout(() => fila.remove(), 400);
                            }
                        } catch (error) {
                            alert("Error en el servidor.");
                        }
                    }
                }
            }
        }
        document.addEventListener('contextmenu', e => e.preventDefault());
    </script>
</body>
</html>
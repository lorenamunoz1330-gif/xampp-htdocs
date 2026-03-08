<?php
require_once 'Database.php';

// Función para concatenar arrays en una celda
function arrayToString($arr) {
    if (!is_array($arr) || empty($arr)) return "-";
    return implode(", ", $arr);
}

// Valoración interés (1-8)
function renderInteres($val) {
    if (empty($val) || !is_numeric($val)) return "-";
    $color = "#ccc";
    if ($val <= 3) $color = "#ef9a9a";      // rojo
    elseif ($val <= 5) $color = "#fff59d"; // amarillo
    else $color = "#a5d6a7";                // verde
    return "<span style='background:$color; padding:3px 6px; border-radius:4px; border:1px solid #999; display:inline-block; min-width:20px; text-align:center;'>" . htmlspecialchars($val) . "</span>";
}

// Lead score (1-100)
function renderLeadScore($val) {
    if (empty($val) || !is_numeric($val)) return "-";
    $color = "#ccc";
    if ($val <= 40) $color = "#ef9a9a";      // bajo
    elseif ($val <= 70) $color = "#fff59d"; // medio
    else $color = "#a5d6a7";                // alto
    return "<span style='background:$color; padding:3px 6px; border-radius:4px; border:1px solid #999; display:inline-block; min-width:30px; text-align:center;'>" . htmlspecialchars($val) . "</span>";
}

try {
    $db = new Database();
    $pdo = $db->getPDO();

    if (!$pdo) {
        die("❌ No se pudo establecer la conexión con la base de datos.");
    }

    $stmt = $pdo->query("SELECT id, application_number, json_data, created_at FROM avatarconvai_logs ORDER BY created_at DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($rows) {
        echo "<h2>📋 Registros en avatarconvai_logs</h2>";
        echo '
        <div id="filters" class="filters-container">
            <h3>🔍 Filtros y Ordenación</h3>
            <div class="filters-controls">
                <!-- Ordenar -->
                <label for="sortSelect">Ordenar por:</label>
                <select id="sortSelect" class="filter-select">
                    <option value="">-- Selecciona --</option>
                    <option value="leadScore">📈 Lead Score (Mayor a menor)</option>
                    <option value="fecha">📅 Fecha (Más recientes)</option>
                </select>

                <!-- Filtrar -->
                <label for="filterSelect">Filtrar:</label>
                <select id="filterSelect" class="filter-select">
                    <option value="">-- Selecciona --</option>
                    <option value="hotLeads">Leads Calientes (Lead > 70)</option>
                    <option value="interest">Interés ≥ 6</option>
                </select>

                <button id="resetFilters" class="btn btn-secondary">🔄 Resetear</button>
            </div>
        </div>
         <button id="exportExcel">Exportar a Excel</button>
        ';



        echo "<button id='deleteAll' style='margin:10px; padding:8px 12px; background:red; color:white; border:none; border-radius:5px; cursor:pointer;'>🗑️ Borrar Todos</button>";

        echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse; width:100%; font-family:Arial, sans-serif; font-size:13px;'>";
        echo "<tr style='background:#e3f2fd; text-align:center;'>
                <th>🆔 #</th>
                <th>📅 Fecha Registro BD</th>
                <th>⏰ Fecha Crítica / Deadline</th>
                <th>🆔 Número Solicitud</th>
                <th>👤 Nombre Completo</th>
                <th>💼 Cargo</th>
                <th>🏢 Empresa</th>
                <th>📞 Teléfono/WhatsApp</th>
                <th>📧 Correo</th>
                <th>📊 Valoración Interés (1-10)</th>
                <th>📈 Lead Score (1-100)</th>
                <th>📝 Comentario Cualitativo</th>
                <th>📌 Proyecto Específico</th>
                <th>💰 Presupuesto Aprobado</th>                
                <th>⭐ Interés Explícito</th>
                <th>📂 Otros Datos</th>
                <th>📂 Propuesta avatar</th>
                <th>📂 Aceptacion propuesta</th>
                <th>📂 Plataforma</th>
                <th>📂 Compromisos</th>
                <th>⭐ Interacciones</th>
                <th>⭐ Tokens</th>
              </tr>";

        foreach ($rows as $row) {
            $json = json_decode($row['json_data'], true);

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['created_at']) . "</td>"; 
             echo "<td>" . (!empty($json['fecha_critica']) ? htmlspecialchars($json['fecha_critica']) : "-") . "</td>";
            echo "<td>" . (!empty($row['application_number']) ? htmlspecialchars($row['application_number']) : "-") . "</td>";

        
           echo "<td>" . (!empty($json['usuario']) ? htmlspecialchars($json['usuario']) : (!empty($json['nombre_completo']) ? htmlspecialchars($json['nombre_completo']) : "-")) . "</td>";
            echo "<td>" . (!empty($json['cargo']) ? htmlspecialchars($json['cargo']) : "-") . "</td>";
            echo "<td>" . (!empty($json['empresa']) ? htmlspecialchars($json['empresa']) : "-") . "</td>";

            $telefono = $json['telefono'] ?? "-";
            $correo   = $json['email'] ?? "-";
            echo "<td>" . htmlspecialchars($telefono) . "</td>";
            echo "<td>" . htmlspecialchars($correo) . "</td>";

            echo "<td>" . renderInteres($json['valoracion_interes'] ?? null) . "</td>";

            echo "<td>" . renderLeadScore($json['lead_score'] ?? null) . "</td>";

           $comentario = !empty($json['comentario_cualitativo']) 
                ? htmlspecialchars($json['comentario_cualitativo']) 
                : "Sin comentario";
            echo "<td>" . $comentario . "</td>";
         
            echo "<td>" . (!empty($json['proyecto_especifico']) ? htmlspecialchars($json['proyecto_especifico']) : "-") . "</td>";

            echo "<td>" . (!empty($json['presupuesto_aprobado']) ? htmlspecialchars($json['presupuesto_aprobado']) : "-") . "</td>";

            echo "<td>" . (!empty($json['interes_explicito']) ? htmlspecialchars($json['interes_explicito']) : "-") . "</td>";

            echo "<td>" . htmlspecialchars(arrayToString($json['otros_datos'] ?? [])) . "</td>";

            echo "<td>" . (!empty($json['propuesta_avatar']) ? htmlspecialchars($json['propuesta_avatar']) : "-") . "</td>";
            echo "<td>" . (!empty($json['aceptacion_propuesta']) ? htmlspecialchars($json['aceptacion_propuesta']) : "-") . "</td>";
            echo "<td>" . (!empty($json['plataforma']) ? htmlspecialchars($json['plataforma']) : "-") . "</td>";
            echo "<td>" . (!empty($json['compromisos']) ? htmlspecialchars($json['compromisos']) : "-") . "</td>";
            echo "<td>" . (isset($json['interactionCounter']) ? htmlspecialchars($json['interactionCounter']) : "-") . "</td>";
            echo "<td>" . (!empty($json['tokens']) ? htmlspecialchars($json['tokens']) : "-") . "</td>";
            echo "<td><button class='deleteLog' data-id='{$row['id']}'>🗑️ Borrar</button></td>";

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "⚠️ No hay registros aún en la base de datos.";
    }
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="js/main.js?v=0.0.5"></script>
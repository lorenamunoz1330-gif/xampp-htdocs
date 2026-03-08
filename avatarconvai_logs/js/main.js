$(document).ready(function() {
    $(document).on("click", ".deleteLog", function() {
        let id = $(this).data("id");
        let row = $(this).closest("tr");

        Swal.fire({
            title: "¿Estás seguro?",
            text: "Escribe la contraseña para eliminar este registro.",
            input: "password",
            inputPlaceholder: "Contraseña",
            inputAttributes: { autocapitalize: "off" },
            showCancelButton: true,
            confirmButtonText: "Borrar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                let password = result.value;

                if (password !== "123") {
                    Swal.fire("❌ Error", "Contraseña incorrecta", "error");
                    return;
                }

                $.post("delete_log.php", { id: id }, function(response) {
                    try {
                        let res = JSON.parse(response);
                        if (res.status === "success") {
                            row.fadeOut(400, function() { $(this).remove(); });
                            Swal.fire("✅ Eliminado", res.message, "success");
                        } else {
                            Swal.fire("❌ Error", res.message, "error");
                        }
                    } catch(e) {
                        Swal.fire("⚠️ Error", "Respuesta inesperada: " + response, "error");
                    }
                });
            }
        });
        
    });

    $(document).on("click", "#deleteAll", function () {
        Swal.fire({
            title: "⚠️ ¿Estás seguro?",
            text: "Esta acción eliminará TODOS los registros de la base de datos.",
            input: "password",
            inputPlaceholder: "Contraseña",
            showCancelButton: true,
            confirmButtonText: "Borrar Todo",
            cancelButtonText: "Cancelar",
            inputAttributes: { autocapitalize: "off" }
        }).then((result) => {
            if (result.isConfirmed) {
                let password = result.value;

              $.post("delete_all.php", { password: password }, function (response) {
                    if (response.status === "success") {
                        $("table").fadeOut(400, function () { $(this).remove(); });
                        Swal.fire("✅ Eliminado", response.message, "success");
                    } else {
                        Swal.fire("❌ Error", response.message, "error");
                    }
                }, "json"); 

            }
        });
    });

    $("#sortSelect").change(function() {
        let value = $(this).val();
        if (value === "leadScore") {
            sortByLeadScore();
        } else if (value === "fecha") {
            sortByFecha();
        }
    });

    $("#filterSelect").change(function() {
        let value = $(this).val();
        if (value === "hotLeads") {
            filterHotLeads();
        } else if (value === "interest") {
            filterByInterest();
        }
    });

    $("#resetFilters").click(function() {
        resetFilters();
    });

      
    function filterHotLeads() {
        $("table tr").each(function (index) {
            if (index === 0) return;
            let leadCell = $(this).find("td").eq(9); 
            let leadScore = parseInt(leadCell.text());

            if (isNaN(leadScore) || leadScore <= 70) {
                $(this).hide();
            } else {
                $(this).show();
            }
        });
    }

   
    function filterByInterest() {
        $("table tr").each(function (index) {
            if (index === 0) return;
            let interestCell = $(this).find("td").eq(8); 
            let interest = parseInt(interestCell.text());

            if (isNaN(interest) || interest <= 6) {
                $(this).hide();
            } else {
                $(this).show();
            }
        });
    }

    
    function sortByLeadScore() {
        let rows = $("table tr").not(":first").get();
        rows.sort(function (a, b) {
            let scoreA = parseInt($(a).find("td").eq(8).text()) || 0;
            let scoreB = parseInt($(b).find("td").eq(8).text()) || 0;
            return scoreB - scoreA; // Descendente
        });
        $.each(rows, function (index, row) {
            $("table").append(row);
        });
    }

    
    function sortByFecha() {
        let rows = $("table tr").not(":first").get();
        rows.sort(function (a, b) {
            let dateA = new Date($(a).find("td").eq(1).text());
            let dateB = new Date($(b).find("td").eq(1).text());
            return dateB - dateA;
        });
        $.each(rows, function (index, row) {
            $("table").append(row);
        });
    }

    function resetFilters() {
        $("table tr").show();
    }

    $("#exportExcel").click(function () {
        let table = document.querySelector("table");
        if (!table) {
            Swal.fire("⚠️ Error", "No se encontró ninguna tabla para exportar.", "error");
            return;
        }       
        let clone = table.cloneNode(true);

        // Quitamos la columna de borrar
        $(clone).find("tr").each(function () {
            $(this).find("td:last, th:last").remove();
        });
        let html = `
            <html xmlns:x="urn:schemas-microsoft-com:office:excel">
            <head><meta charset="UTF-8"></head>
            <body>${clone.outerHTML}</body>
            </html>`;

        let blob = new Blob([html], { type: "application/vnd.ms-excel" });

        let a = document.createElement("a");
        let url = URL.createObjectURL(blob);
        a.href = url;

        let fecha = new Date().toISOString().slice(0, 10);
        a.download = `Ezphera_Leads_${fecha}.xls`;

        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);

        URL.revokeObjectURL(url);
    });


});
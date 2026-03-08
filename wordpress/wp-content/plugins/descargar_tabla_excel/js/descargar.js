jQuery(document).on("click","#descargar_datostable", function(){
         ExportToExcel_All(1);
         console.log("click");
});

function ExportToExcel_All(type, fn, dl) {

  type='xlsx';

    var elt = document.getElementById('usuarios');

   var wb = XLSX.utils.table_to_book(elt, { sheet: 'usuarios' });

   return dl ?

     XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):

     XLSX.writeFile(wb, fn || ("Usuarios." + (type || 'xlsx')));

}
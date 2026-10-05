import sys
import re

file_path = 'resources/views/Expedientes/ModalRealizarPrestamo.blade.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace the blur listener with click listener
content = re.sub(
    r'if\(\s*cedulaInput\s*\)\s*\{\s*cedulaInput\.addEventListener\(\"blur\",\s*function\(\)\s*\{\s*let cedula = this\.value;',
    'let btnBuscar = document.getElementById("btn-buscar-cedula");\n    if(btnBuscar) {\n        btnBuscar.addEventListener("click", function() {\n            let cedula = cedulaInput.value;',
    content
)

# Add the else block for alert
content = re.sub(
    r'\}\s*\n\s*\}\)\n\s*\.catch',
    '} else {\n                            alert("Empleado no encontrado. Puede ingresar el nombre y seleccionar el despacho manualmente.");\n                        }\n                    })\n                    .catch',
    content
)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print("Replacement successful.")

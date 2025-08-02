<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuario</title>
    <link rel="stylesheet" href="vaidroll.css">
</head>
<body>
    <div style="padding: 1em 0;">
        <a href="index.html">Regresar</a>
    </div>

    <table id="dataTable">
        </table>

    <script type="module">
        // Import the functions you need from the SDKs you need
        import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
        import { getDatabase, ref, onValue } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";
        import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-analytics.js";

        // Your web app's Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyDzlQk2SyaPP6ZUG6go5rQNA-jTiklPi2o",
            authDomain: "proyecto-inventario-e1926.firebaseapp.com",
            databaseURL: "https://proyecto-inventario-e1926-default-rtdb.firebaseio.com",
            projectId: "proyecto-inventario-e1926",
            storageBucket: "proyecto-inventario-e1926.firebasestorage.app",
            messagingSenderId: "163168990315",
            appId: "1:163168990315:web:a7e9574df4cf62a4c9ad2e",
            measurementId: "G-XWGVWEW4DX"
        };

        // Initialize Firebase
        const app = initializeApp(firebaseConfig);
        const analytics = getAnalytics(app);
        const database = getDatabase(app);

        // Referencia a tu base de datos (nodo Proyecto)
        const proyectoRef = ref(database, 'Proyecto');

        // Escucha cambios en tiempo real
        onValue(proyectoRef, (snapshot) => {
            const data = snapshot.val();
            const table = document.getElementById('dataTable');
            let html = '<tr><th>Producto</th><th>Cantidad</th><th>ID</th><th>Precio</th></tr>';

            if (data) {
                for (const [key, value] of Object.entries(data)) {
                    // 2. Se eliminan las comillas de cada valor usando .replaceAll('"', '')
                    const producto = String(value.Producto || key).replaceAll('"', '');
                    const cantidad = String(value.Cantidad || 'N/A').replaceAll('"', '');
                    const id = String(value.ID || 'N/A').replaceAll('"', '');
                    const precio = String(value.Precio || 'N/A').replaceAll('"', '');

                    html += `
                        <tr>
                            <td>${producto}</td>
                            <td>${cantidad}</td>
                            <td>${id}</td>
                            <td>${precio}</td>
                        </tr>
                    `;
                }
            } else {
                html += '<tr><td colspan="4">No hay datos</td></tr>';
            }

            table.innerHTML = html;
        });
    </script>
</body>
</html>

<?php
// 1. Conexión a la base de datos MySQL
$conexion = new mysqli("localhost", "root", "", "sistema_productos");

// Verificar si hay error en la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 2. Insertar nuevo producto en phpMyAdmin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $precio = $_POST['precio'];

    $stmt = $conexion->prepare("INSERT INTO productos (nombre, categoria, precio) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $nombre, $categoria, $precio);
    $stmt->execute();
    $stmt->close();

    // Recargar página para limpiar el formulario
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 3. Eliminar producto de phpMyAdmin
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 4. Consultar todos los productos
$resultado = $conexion->query("SELECT * FROM productos ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestor de Productos</title>
  <style>
    :root {
      --lila: #5b58ff;
      --lila-oscuro: #050207;
      --rosa: #f889c8;
      --fondo: #d6b2fa;
      --texto: #020003;
    }

    body {
      background-image: url(https://i.pinimg.com/1200x/da/f2/86/daf286935aafe70d48767d74e0c9bdae.jpg);
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--texto);
      margin: 0;
      padding: 2rem;
    }

    .container {
      max-width: 850px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      color: var(--lila-oscuro);
      margin-bottom: 1.5rem;
      font-size: 3.5rem;
      font-weight: bold;
    }

    .card {
      background: white;
      padding: 1.5rem;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(216, 180, 254, 0.3);
      margin-bottom: 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 0.8rem;
    }

    input {
      padding: 0.8rem;
      border: 2px solid var(--lila);
      border-radius: 10px;
      outline: none;
      font-size: 0.95rem;
    }

    input:focus {
      border-color: var(--rosa);
    }

    button {
      background: linear-gradient(135deg, var(--lila), var(--rosa));
      color: var(--texto);
      border: none;
      padding: 0.8rem;
      font-weight: bold;
      border-radius: 10px;
      cursor: pointer;
      transition: transform 0.2s, opacity 0.2s;
    }

    button:hover {
      transform: scale(1.01);
      opacity: 0.9;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 0.8rem;
      text-align: left;
      border-bottom: 1px solid var(--lila);
    }

    th {
      color: var(--lila-oscuro);
    }

    .btn-eliminar {
      background: #fecdd3;
      color: #9f1239;
      padding: 0.4rem 0.8rem;
      border-radius: 8px;
      font-size: 0.85rem;
      text-decoration: none;
      display: inline-block;
      font-weight: bold;
    }

    .btn-eliminar:hover {
      background: #f43f5e;
      color: white;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Gestor de Productos </h1>

    <!-- Sección de Búsqueda y Registro -->
    <section class="card">
      <input type="text" id="buscar" placeholder="🔍 Buscar producto por nombre..." onkeyup="filtrarProductos()">
      
      <form method="POST" action="">
        <input type="text" name="nombre" placeholder="Nombre del producto" required>
        <input type="text" name="categoria" placeholder="Categoría" required>
        <input type="number" name="precio" step="0.01" placeholder="Precio (Q.)" required>
        <button type="submit" name="agregar">Añadir Producto</button>
      </form>
    </section>

    <!-- Tabla de Resultados desde MySQL -->
    <section class="card">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="tablaCuerpo">
          <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($prod = $resultado->fetch_assoc()): ?>
              <tr>
                <td>#<?php echo $prod['id']; ?></td>
                <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                <td>Q.<?php echo number_format($prod['precio'], 2); ?></td>
                <td>
                  <a href="?eliminar=<?php echo $prod['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align: center;">No hay productos guardados en la base de datos.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </div>

  <script>
    // Filtro instantáneo de la tabla sin recargar la página
    function filtrarProductos() {
      const texto = document.getElementById('buscar').value.toLowerCase();
      const filas = document.querySelectorAll('#tablaCuerpo tr');

      filas.forEach(fila => {
        const nombre = fila.children[1] ? fila.children[1].textContent.toLowerCase() : '';
        const categoria = fila.children[2] ? fila.children[2].textContent.toLowerCase() : '';
        
        if (nombre.includes(texto) || categoria.includes(texto)) {
          fila.style.display = '';
        } else {
          fila.style.display = 'none';
        }
      });
    }
  </script>

</body>
</html>
<?php
function ObtenerPlato($conexion, $filtro = null){
    $sql = "SELECT * FROM platos WHERE 1=1";
    
    if($filtro){
        if(isset($filtro['categoria']) && !empty($filtro['categoria'])){
            $categoria = mysqli_real_escape_string($conexion, $filtro['categoria']);
            $sql .= " AND categoria = '$categoria'";
        }
        if(isset($filtro['busqueda']) && !empty($filtro['busqueda'])){
            $busqueda = mysqli_real_escape_string($conexion, $filtro['busqueda']);
            $sql .= " AND (nombre LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%')";
        }
        if(isset($filtro['orden'])){
            $orden = $filtro['orden'] === 'asc' ? 'ASC' : 'DESC';
            $sql .= " ORDER BY precio $orden";
        }
    }
    
    $resultado = $conexion->query($sql);
    
    if(!$resultado){
        return ['error' => 'Error en la consulta: ' . $conexion->error];
    }

    $platos = [];
    if($resultado->num_rows > 0){
        while($fila = $resultado->fetch_assoc()){
            $platos[] = $fila;
        }
    }
    return $platos;
}


function ObtenerPlatoPorId($conexion, $id){
    $id = (int)$id;
    $sql = "SELECT * FROM platos WHERE id = $id";
    $resultado = $conexion->query($sql);
    
    if($resultado && $resultado->num_rows > 0){
        return $resultado->fetch_assoc();
    }
    return null;
}

function ObtenerCategorias($conexion){
    $sql = "SELECT DISTINCT categoria FROM platos ORDER BY categoria";
    $resultado = $conexion->query($sql);
    
    $categorias = [];
    if($resultado && $resultado->num_rows > 0){
        while($fila = $resultado->fetch_assoc()){
            $categorias[] = $fila['categoria'];
        }
    }
    return $categorias;
}

function ValidarConexion($conexion){
    if(!$conexion){
        return false;
    }
    return true;
}

function FormatearPrecio($precio){
    return number_format($precio, 2, '.', ',');
}
?>
# Notas de implementación actual

## Ya construido
- esqueleto manual tipo Laravel
- repositorio mock basado en JSON
- servicios por módulo principal
- controladores API mock
- runner local con `public/index.php`
- datos ficticios por módulo

## Lógica aproximada ya reflejada
- ventas y detalles separados
- inventario actual + movimientos
- caja separada por sesión y movimientos
- créditos y pagos separados
- historial aislado
- configuración key-value

## Pendiente para siguiente fase
- operaciones de creación reales (store)
- validación de reglas del negocio
- transacciones
- sincronización entre venta -> inventario -> caja -> crédito
- migración a Laravel real y DB

<?= $header ?>

<div class="row">
  <div class="col-md-12">
    <h5>Registro de Productos</h5>
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-productos">
      Nuevo producto
    </button>

    <table class="table table-sm mt-3">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Stock</th>
          <th>Precio</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="content-productos">

      </tbody>
    </table>

  </div>
</div>

<div class="modal fade" id="modal-productos" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modalProductosLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalProductosLabel">Complete el formulario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formulario-productos" autocomplete="off">

          <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" class="rounded-0 form-control" id="nombre" required maxlength="120">
          </div>

          <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <textarea class="rounded-0 form-control" id="descripcion" rows="3"></textarea>
          </div>

          <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" class="rounded-0 form-control text-right" id="stock" min="0" step="1" required>
          </div>

          <div class="form-group">
            <label for="precio">Precio</label>
            <input type="text" class="rounded-0 form-control text-right" id="precio" required>
          </div>

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn rounded-0 btn-sm btn-outline-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" form="formulario-productos" class="btn rounded-0 btn-sm btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    const tabla = document.querySelector('#content-productos')
    const formulario = document.querySelector('#formulario-productos')

    function notificar(mensaje = '') {
      Swal.fire({
        text: mensaje,
        icon: 'info',
        position: 'top-end',
        timer: 2500,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        background: '#ffeaa7'
      })
    }

    function escaparHtml(texto) {
      const div = document.createElement('div')
      div.textContent = texto == null ? '' : String(texto)
      return div.innerHTML
    }

    async function registrarProducto() {
      try {
        const producto = {
          nombre: document.querySelector('#nombre').value,
          descripcion: document.querySelector('#descripcion').value,
          stock: document.querySelector('#stock').value,
          precio: document.querySelector('#precio').value
        }

        const response = await fetch(`<?= base_url('productos/registrar') ?>`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(producto)
        })

        const data = await response.json()
        notificar(data.message)

        if (!data.success) { return }

        $('#modal-productos').modal('hide')
        formulario.reset()
        obtenerProductos()
      } catch (e) {
        console.error('No se logró registrar:', e)
      }
    }

    async function obtenerProductos() {
      try {
        const response = await fetch(`<?= base_url('productos/listar') ?>`)
        const data = await response.json()

        if (response.status != 200) { return }
        if (!data) { return }

        tabla.innerHTML = ''

        data.forEach(element => {
          const desc = element.descripcion ? String(element.descripcion) : ''
          const descCorta = desc.length > 60 ? desc.substring(0, 60) + '…' : desc
          tabla.innerHTML += `
          <tr>
            <td>${element.id}</td>
            <td>${escaparHtml(element.nombre)}</td>
            <td>${escaparHtml(descCorta)}</td>
            <td>${escaparHtml(element.stock)}</td>
            <td>${escaparHtml(element.precio)}</td>
            <td>
              <a href='#' class='btn btn-sm btn-info'>Editar</a>
              <a href='#' class='btn btn-sm btn-danger'>Eliminar</a>
            </td>
          </tr>
          `
        })
      } catch (e) {
        console.error('Error al obtener los datos:', e)
      }
    }

    formulario.addEventListener('submit', function (event) {
      event.preventDefault()

      if (!confirm('¿Registramos este producto?')) { return }
      registrarProducto()
    })

    obtenerProductos()
  })
</script>

<?= $footer ?>

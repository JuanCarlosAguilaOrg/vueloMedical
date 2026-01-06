<template>

  <div>
    <!-- BUSCADOR -->
    <div class="mb-3 d-flex justify-content-between align-items-center">

  <input
    type="text"
    class="form-control w-50"
    placeholder="Buscar pacientes..."
    v-model="search"
  />

  <a href="/pacientes/create" class="btn btn-primary btn-sm ms-2">
    Crear Paciente
  </a>

</div>
    <!-- TABLA -->
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Fecha Nacimiento</th>
            <th>Sexo</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Acciones</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="(paciente, index) in pacientes.data" :key="paciente.id">
            <td>{{ pacientes.from + index }}</td>
            <td>{{ paciente.nombre }}</td>
            <td>{{ paciente.apellido }}</td>
            <td>{{ paciente.fecha_nacimiento }}</td>
            <td>{{ paciente.sexo }}</td>
            <td>{{ paciente.telefono }}</td>
            <td>{{ paciente.correo_electronico }}</td>
            <td>{{ paciente.direccion }}</td>
            <td>
              <a :href="`/pacientes/${paciente.id}`" class="btn btn-sm btn-primary">Ver</a>
              <a :href="`/pacientes/${paciente.id}/edit`" class="btn btn-sm btn-success">Editar</a>
              <button class="btn btn-sm btn-danger" @click="eliminar(paciente.id)">
                Eliminar
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- PAGINACIÓN -->
    <nav>
      <ul class="pagination">
        <li
          v-for="link in pacientes.links"
          :key="link.label"
          class="page-item"
          :class="{ active: link.active, disabled: !link.url }"
        >
          <a class="page-link" href="#" @click.prevent="changePage(link.url)">
            <span v-html="link.label"></span>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'


const pacientes = ref({
  data: [],
  links: [],
  from: 1
})

const search = ref('')
let timeout = null

const fetchPacientes = async (url = '/api/pacientes') => {
  if (typeof url !== 'string') return

  const { data } = await axios.get(url, {
    params: { search: search.value }
  })

  pacientes.value = data
}

watch(search, () => {
  clearTimeout(timeout)
  timeout = setTimeout(() => {
    fetchPacientes('/api/pacientes')
  }, 400)
})

const changePage = (url) => {
  if (url) fetchPacientes(url)
}

const eliminar = async (id) => {
  if (!confirm('¿Seguro que deseas eliminar?')) return
  await axios.delete(`/api/pacientes/${id}`)
  fetchPacientes()
}

onMounted(fetchPacientes)
</script>

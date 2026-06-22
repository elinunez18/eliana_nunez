<template>
  <div class="card">
    <h2>Eventos</h2>

    <!-- FORMULARIO -->
    <form @submit.prevent="guardarEvento" class="form-grid">
      <input v-model="form.nombre_evento" placeholder="Nombre del evento" required />
      <input v-model="form.fecha" type="date" required />
      <select v-model="form.id_localidad" required>
        <option value="">-- Localidad --</option>
        <option v-for="loc in localidades" :key="loc.id" :value="loc.id">
          {{ loc.nombre_localidad }} ({{ loc.eventos_count }})
        </option>
      </select>
      <button type="submit">{{ editandoId ? 'Actualizar' : 'Crear' }}</button>
      <button type="button" v-if="editandoId" @click="cancelarEdicion">Cancelar</button>
    </form>
    <p v-if="errores.length" class="error">{{ errores.join(', ') }}</p>

    <!-- FILTROS -->
    <div class="filtros">
      <input v-model="filtros.nombre" placeholder="Buscar por nombre" @input="cargarEventos" />
      <input v-model="filtros.fecha_desde" type="date" @change="cargarEventos" />
      <input v-model="filtros.fecha_hasta" type="date" @change="cargarEventos" />
      <div class="checkboxes">
        <label v-for="loc in localidades" :key="loc.id">
          <input type="checkbox" :value="loc.id" v-model="filtros.localidades" @change="cargarEventos" />
          {{ loc.nombre_localidad }}
        </label>
      </div>
    </div>

    <!-- TABLA -->
    <table>
      <thead>
        <tr><th>Evento</th><th>Localidad</th><th>Fecha</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <template v-for="ev in eventos" :key="ev.id">
          <tr @click="toggleExpand(ev.id)" class="fila-evento">
            <td>{{ ev.nombre_evento }}</td>
            <td>{{ ev.localidad?.nombre_localidad }}</td>
            <td>{{ ev.fecha }}</td>
            <td>
              <button @click.stop="editarEvento(ev)">Editar</button>
              <button @click.stop="eliminarEvento(ev)">Eliminar</button>
            </td>
          </tr>
          <tr v-if="expandedId === ev.id">
            <td colspan="4" class="detalle">
              ID: {{ ev.id }} | Creado: {{ ev.created_at }}
            </td>
          </tr>
        </template>
      </tbody>
    </table>

    <!-- SNACKBAR -->
    <div v-if="snackbar.visible" class="snackbar">
      {{ snackbar.message }}
      <button @click="deshacer">Deshacer</button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import api from '../axios';

const props = defineProps(['localidades']);
const emit = defineEmits(['actualizarLocalidades']);

const eventos = ref([]);
const expandedId = ref(null);
const editandoId = ref(null);
const errores = ref([]);

const form = reactive({ nombre_evento: '', fecha: '', id_localidad: '' });
const filtros = reactive({ nombre: '', fecha_desde: '', fecha_hasta: '', localidades: [] });

const snackbar = reactive({ visible: false, message: '', eventoEliminado: null });

async function cargarEventos() {
  const res = await api.get('/eventos', { params: filtros });
  eventos.value = res.data;
}

function toggleExpand(id) {
  expandedId.value = expandedId.value === id ? null : id;
}

async function guardarEvento() {
  errores.value = [];
  try {
    if (editandoId.value) {
      await api.put(`/eventos/${editandoId.value}`, form);
    } else {
      await api.post('/eventos', form);
    }
    resetForm();
    cargarEventos();
    emit('actualizarLocalidades');
  } catch (e) {
    errores.value = Object.values(e.response?.data?.errors || {}).flat();
  }
}

function editarEvento(ev) {
  editandoId.value = ev.id;
  form.nombre_evento = ev.nombre_evento;
  form.fecha = ev.fecha;
  form.id_localidad = ev.id_localidad;
}

function cancelarEdicion() {
  resetForm();
}

function resetForm() {
  editandoId.value = null;
  form.nombre_evento = '';
  form.fecha = '';
  form.id_localidad = '';
}

async function eliminarEvento(ev) {
  await api.delete(`/eventos/${ev.id}`);
  snackbar.eventoEliminado = ev;
  snackbar.message = `Evento "${ev.nombre_evento}" eliminado`;
  snackbar.visible = true;
  cargarEventos();
  emit('actualizarLocalidades');
  setTimeout(() => (snackbar.visible = false), 5000);
}

async function deshacer() {
  const ev = snackbar.eventoEliminado;
  if (!ev) return;
  await api.post('/eventos', {
    nombre_evento: ev.nombre_evento,
    fecha: ev.fecha,
    id_localidad: ev.id_localidad,
  });
  snackbar.visible = false;
  cargarEventos();
  emit('actualizarLocalidades');
}

onMounted(cargarEventos);
defineExpose({ cargarEventos });
</script>
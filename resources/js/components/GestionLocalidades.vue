<template>
  <div class="card">
    <h2>Localidades</h2>

    <form @submit.prevent="crearLocalidad" class="form-inline">
      <input v-model="nuevaLocalidad" placeholder="Nombre de la localidad" required />
      <button type="submit">Agregar</button>
    </form>

    <ul>
      <li v-for="loc in localidades" :key="loc.id">
        {{ loc.nombre_localidad }} ({{ loc.eventos_count }})
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted, defineExpose } from 'vue';
import api from '../axios';

const localidades = ref([]);
const nuevaLocalidad = ref('');

async function cargarLocalidades() {
  const res = await api.get('/localidades');
  localidades.value = res.data;
}

async function crearLocalidad() {
  await api.post('/localidades', { nombre_localidad: nuevaLocalidad.value });
  nuevaLocalidad.value = '';
  cargarLocalidades();
}

onMounted(cargarLocalidades);

// para que el componente padre pueda refrescar la lista cuando se cree un evento
defineExpose({ cargarLocalidades, localidades });
</script>
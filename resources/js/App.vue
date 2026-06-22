<template>
  <div class="container">
    <h1>Gestión de Eventos</h1>
    <GestionLocalidades ref="localidadesRef" />
    <GestionEventos :localidades="localidades" @actualizarLocalidades="refrescarLocalidades" />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import GestionLocalidades from './components/GestionLocalidades.vue';
import GestionEventos from './components/GestionEventos.vue';

const localidadesRef = ref(null);
const localidades = computed(() => localidadesRef.value?.localidades || []);

function refrescarLocalidades() {
  localidadesRef.value?.cargarLocalidades();
}
</script>
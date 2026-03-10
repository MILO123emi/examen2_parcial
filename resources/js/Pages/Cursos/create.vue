<template>
    <AuthenticatedLayout>
    <v-sheet class="mx-auto" width="300">
        <v-form :disabled="!isEnabled">
            <v-text-field v-model="codigocurso" label="Codigo Curso"></v-text-field>
            <v-text-field v-model="descripcion" label="Descripcion"></v-text-field>
            <v-text-field v-model="creditos" label="Creditos"></v-text-field>
            <v-text-field v-model="anioAcademico" label="AnioAcademico"></v-text-field>
            <v-text-field v-model="capacidad" label="Capacidad"></v-text-field>
            <v-text-field v-model="Estado" label="Estado"></v-text-field>
            <v-select
                v-model="role"
                :disabled="isAdmin || undefined"
                :items="['Progra 2', 'Progra 1', 'Entornos Visuales', 'Progra movil', 'Progrmaacion Multiplataforma', 'Redes 1', 'Redes 2', 'Base de datos 1', 'Bases de datos 2', 'Bases de datos Multidemensionales']"
            ></v-select>
        </v-form>
        <v-btn :href="route('cursos.index')">Guardar</v-btn>
    </v-sheet>
    </AuthenticatedLayout>
</template>
<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const isEnabled = ref(true)
const firstName = ref('')
const lastName = ref('')
const isAdmin = ref(false)
const role = ref()
</script>

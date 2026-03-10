
<template>
              <AuthenticatedLayout>
                  <v-btn :href="route('cursos.create')">Agregar Curso</v-btn>
                  <v-data-table-virtual
                      :headers="headers"
                      :items="virtualBoats"
                      height="400"
                      item-value="name"
                      fixed-header
                  ></v-data-table-virtual>

              </AuthenticatedLayout>
               </template>
           <script setup>
               import { computed } from 'vue'
               import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

               const headers = [
                   { title: 'Curso', align: 'start', key: 'name' },
                   { title: 'Codigo Curso', align: 'end', key: 'codigo' },
                   { title: 'Descripcion', align: 'start', key: 'descripcion' },
                   { title: 'Creditos', align: 'end', key: 'creditos' },
                   { title: 'Id Docente', align: 'end', key: 'teacher_id' },
                   { title: 'Año Academico', align: 'end', key: 'anio_academico' },
                   { title: 'Capacidad', align: 'end', key: 'capacidad' },
                   { title: 'Estado', align: 'end', key: 'estado' },
               ]
               const boats = [
                   {
                       name: 'Progra 1',
                       codigo: 213,
                       descripcion: 'Programacion facil',
                       creditos: 6,
                       teacher_id: 34,
                       anio_academico: "Primero",
                       capacidad:50,
                       estado: 'lleno',
                   },
                   {
                       name: 'Progra 2',
                       codigo: 214,
                       descripcion: 'Programacion semi facil',
                       creditos: 5,
                       teacher_id: 33,
                       anio_academico: "Primero",
                       capacidad:40,
                       estado: 'lleno',
                   },
                   {
                       name: 'Entornos Visuales',
                       codigo: 215,
                       descripcion: 'Programacion orientada a objetos',
                       creditos: 7,
                       teacher_id: 37,
                       anio_academico: 'Segundo',
                       capacidad:50,
                       estado: 'vacio',
                   },
                   {
                       name: 'Progra movil',
                       codigo: 217,
                       descripcion: 'Programacion en android',
                       creditos: 6,
                       teacher_id: 34,
                       anio_academico: 'Segundo',
                       capacidad:50,
                       estado: 'lleno',
                   },
                   {
                       name: 'Programacion Multiplataforma',
                       codigo: 219,
                       descripcion: 'Desarollo multiplataforma',
                       creditos: 6,
                       teacher_id: 39,
                       anio_academico: 'Segundo',
                       capacidad:40,
                       estado: 'vacio',
                   },
                   {
                       name: 'Redes 1',
                       codigo: 220,
                       descripcion: 'Redes y telecomunicaciones',
                       creditos: 6,
                       teacher_id: 32,
                       anio_academico: 'Segundo',
                       capacidad:25,
                       estado: 'lleno',
                   },
                   {
                       name: 'Redes 2',
                       codigo: 221,
                       descripcion: 'Servidores y redes',
                       creditos: 6,
                       teacher_id: 34,
                       anio_academico: 'Tercero',
                       capacidad:20,
                       estado: 'lleno',
                   },
                   {
                       name: 'Base de datos 1',
                       codigo: 223,
                       descripcion: 'Gestion de bases de datos en mysql',
                       creditos: 6,
                       teacher_id: 31,
                       anio_academico: 'Primero',
                       capacidad:60,
                       estado: 'lleno',
                   },
                   {
                       name: 'Bases de datos 2',
                       codigo: 224,
                       descripcion: 'Funciones avanzadas en bases de datos oltp',
                       creditos: 6,
                       teacher_id: 31,
                       anio_academico: 'Segundo',
                       capacidad:40,
                       estado: 'vacio',
                   },
                   {
                       name: 'Bases de datos Multidimensionales',
                       codigo: 225,
                       descripcion: 'Bases de datos desnormalizadas',
                       creditos: 8,
                       teacher_id: 31,
                       anio_academico: 'Tercero',
                       capacidad:25,
                       estado: 'lleno',
                   },
               ]

               const virtualBoats = computed(() => {
                   return [...Array(10000).keys()].map(i => {
                       const boat = { ...boats[i % 10] }

                       return boat
                   })
               })

               function formatPrice (value) {
                   return `$${value.toFixed(0).replace(/\d(?=(\d{3})+$)/g, '$&,')}`
               }
           </script>

<style scoped>

</style>

<!-- src/components/MyComponent.vue -->
<template>
  <div v-if="loading">Carregando...</div>
  <div v-else-if="error">Erro: {{ error.message }}</div>
  <div v-else>
    <ul>
      <li v-for="user in data.users" :key="user.id">{{ user.name }}</li>
    </ul>
  </div>
</template>

<script setup>
import gql from 'graphql-tag'

const { result: data, loading, error } = useQuery(gql`
  query GetUsers {
    users {
      id
      name
    }
  }
`)
</script>
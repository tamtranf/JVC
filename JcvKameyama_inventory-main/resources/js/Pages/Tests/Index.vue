<template>
  <div class="container">
    <h1>Tantosha List</h1>

    <div v-if="loading" class="mt-3">Loading...</div>

    <div v-else class="mt-3">
      <ul class="list-unstyled">
        <li v-for="tanto in tantos" :key="tanto.tantosha_mei" class="mb-2">
          {{ tanto.tantosha_mei }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import axios from 'axios'

  const tantos = ref([])
  const loading = ref(true)

  const fetchTantos = async () => {
    try {
      const response = await axios.get('/api/tanto-list')
      tantos.value = response.data
    } catch (error) {
      console.error('Error fetching tantos:', error)
    } finally {
      loading.value = false
    }
  }

  onMounted(() => {
    fetchTantos()
  })
</script>

<style>
  .container {
    padding: 20px;
    color: #665665; /* Using the specified default text color */
  }
</style>

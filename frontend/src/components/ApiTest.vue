<script setup lang="ts">
import { ref, onMounted } from 'vue'

interface ApiResponse {
  message: string
  timestamp?: string
  status?: string
}

interface ItemData {
  name: string
  description: string
}

interface ItemResponse {
  message: string
  id: string
  data: ItemData
}

const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
const message = ref<string>('')
const loading = ref<boolean>(false)
const error = ref<string>('')
const itemId = ref<string>('1')
const itemData = ref<ItemResponse | null>(null)

const fetchHello = async () => {
  loading.value = true
  error.value = ''
  try {
    const response = await fetch(`${apiUrl}/hello`)
    const data: ApiResponse = await response.json()
    message.value = data.message
  } catch (err) {
    error.value = `Failed to fetch from API. Make sure Laravel backend is running at ${apiUrl.replace('/api', '')}`
    console.error('API Error:', err)
  } finally {
    loading.value = false
  }
}

const fetchItem = async () => {
  loading.value = true
  error.value = ''
  try {
    const response = await fetch(`${apiUrl}/hello/${itemId.value}`)
    const data: ItemResponse = await response.json()
    itemData.value = data
  } catch (err) {
    error.value = 'Failed to fetch item from API'
    console.error('API Error:', err)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchHello()
})
</script>

<template>
  <div class="api-test">
    <h2>Laravel API Integration</h2>
    
    <div class="card">
      <h3>Basic API Call</h3>
      <button @click="fetchHello" :disabled="loading">
        {{ loading ? 'Loading...' : 'Fetch from API' }}
      </button>
      
      <div v-if="message" class="success">
        <p>{{ message }}</p>
      </div>
      
      <div v-if="error" class="error">
        <p>{{ error }}</p>
      </div>
    </div>

    <div class="card">
      <h3>Fetch Item by ID</h3>
      <div class="input-group">
        <input 
          v-model="itemId" 
          type="text" 
          placeholder="Enter item ID"
          @keyup.enter="fetchItem"
        />
        <button @click="fetchItem" :disabled="loading">
          Fetch Item
        </button>
      </div>
      
      <div v-if="itemData" class="item-data">
        <h4>Item Details:</h4>
        <p><strong>ID:</strong> {{ itemData.id }}</p>
        <p><strong>Name:</strong> {{ itemData.data.name }}</p>
        <p><strong>Description:</strong> {{ itemData.data.description }}</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.api-test {
  padding: 2rem;
  max-width: 800px;
  margin: 0 auto;
}

h2 {
  color: #42b983;
  margin-bottom: 2rem;
}

.card {
  background: #f9f9f9;
  border-radius: 8px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

h3 {
  margin-top: 0;
  color: #2c3e50;
}

button {
  background: #42b983;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
  transition: background 0.3s;
}

button:hover:not(:disabled) {
  background: #35a372;
}

button:disabled {
  background: #cccccc;
  cursor: not-allowed;
}

.input-group {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
}

input {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.success {
  margin-top: 1rem;
  padding: 1rem;
  background: #d4edda;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
  color: #155724;
}

.error {
  margin-top: 1rem;
  padding: 1rem;
  background: #f8d7da;
  border: 1px solid #f5c6cb;
  border-radius: 4px;
  color: #721c24;
}

.item-data {
  margin-top: 1rem;
  padding: 1rem;
  background: white;
  border-radius: 4px;
  border: 1px solid #ddd;
}

.item-data h4 {
  margin-top: 0;
  color: #42b983;
}

.item-data p {
  margin: 0.5rem 0;
}
</style>

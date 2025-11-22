// resources/js/composables/useQuery.js
import { ref, onMounted, getCurrentInstance } from 'vue'
import { apolloClient } from '../apolloClient'

export function useQuery(query, variables = {}) {
  const data = ref(null)
  const loading = ref(true)
  const error = ref(null)
  const executed = ref(false)

  const execute = async () => {
    loading.value = true
    error.value = null

    try {
      const result = await apolloClient.query({
        query,
        variables,
        fetchPolicy: 'network-only' // ou 'cache-first' se quiser usar cache
      })
      data.value = result.data
    } catch (err) {
      error.value = err
      console.error('GraphQL Error:', err)
    } finally {
      loading.value = false
      executed.value = true
    }
  }

  // Executa automaticamente no cliente (não no SSR)
  if (typeof window !== 'undefined') {
    onMounted(() => {
      if (!executed.value) execute()
    })
  }

  return {
    data,
    loading,
    error,
    refetch: execute
  }
}
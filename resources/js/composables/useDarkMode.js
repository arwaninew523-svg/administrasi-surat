import { ref, watch, onMounted } from 'vue'

export function useDarkMode() {
  const isDark = ref(false)

  // Cek preferensi dari localStorage
  onMounted(() => {
    isDark.value = localStorage.getItem('theme') === 'dark'
    updateHtmlClass()
  })

  // Update class HTML setiap kali berubah
  watch(isDark, () => {
    localStorage.setItem('theme', isDark.value ? 'dark' : 'light')
    updateHtmlClass()
  })

  function updateHtmlClass() {
    const html = document.documentElement
    if (isDark.value) {
      html.classList.add('dark')
    } else {
      html.classList.remove('dark')
    }
  }

  function toggleDark() {
    isDark.value = !isDark.value
  }

  return { isDark, toggleDark }
}
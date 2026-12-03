import './assets/main.css'

import { createApp } from 'vue'
import { Capacitor } from '@capacitor/core'
import { OtaKit } from '@otakit/capacitor-updater'

import App from './App.vue'
import router from './router'
import { initTheme } from './lib/theme'

initTheme()

createApp(App).use(router).mount('#app')

// Confirm successful startup for OtaKit on Android/iOS
if (Capacitor.isNativePlatform()) {
  OtaKit.notifyAppReady()
}

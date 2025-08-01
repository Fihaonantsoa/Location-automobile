<template>
  <header class="bg-white shadow px-4 py-3 flex items-center justify-between">
    <div class="text-3xl font-bold text-blue-300 flex">
      <i class="text-slate-600">e-</i>automobil
      <img src="../../public/sprinter.png" alt="icon" class="w-30 icon_auto grayscale hover:grayscale-0">
    </div>

    <nav class="w-160 hidden lg:flex gap-3">
        <router-link to="/home">
            <button class="bg-gray-500 cursor-pointer hover:bg-gray-800 text-white w-full px-7 py-2 font-bold rounded">
                Home
            </button>
        </router-link>
        <router-link to="/main">    
            <button class="bg-gray-500 cursor-pointer hover:bg-gray-800 text-white w-full py-2 px-7 font-bold rounded">
                Liste
            </button>
        </router-link>
        <router-link to="/data">
            <button class="bg-gray-500 hover:bg-gray-800 cursor-pointer text-white w-full py-2 px-7 font-bold rounded">
                Nouvelle
            </button>
        </router-link>
        <router-link to="/bilan">
            <button class="bg-gray-500 hover:bg-gray-800 text-white cursor-pointer w-full py-2 px-7 font-bold rounded">
                Bilan
            </button>
        </router-link>
        <button @click="deconnexion" class="bg-gray-500 hover:bg-gray-800 text-white cursor-pointer w-full py-2 px-7 font-bold rounded">
            Deconnexion
        </button>
    </nav>
    <button @click="isOpen = true" class="lg:hidden">
      <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>

    <!-- Overlay and offcanvas -->
    <transition name="overlay-fade">
      <div
        v-if="isOpen"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
        @click.self="isOpen = false"
      ></div>
    </transition>

    <transition name="slide-in">
      <div
        v-if="isOpen"
        class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg z-50 p-6 lg:hidden"
      >
        <div class="flex justify-between mb-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-500">Menu</h1>
            </div>
            <button @click="isOpen = false" class="mb-4 text-gray-700">✕</button>
        </div>
        <nav class="">
            <router-link to="/home">
                <button class="bg-gray-500 cursor-pointer hover:bg-gray-800 text-white w-full py-2 my-2 font-bold rounded">
                    Home
                </button>
            </router-link>
            <router-link to="/main">    
                <button class="bg-gray-500 cursor-pointer hover:bg-gray-800 text-white w-full py-2 my-2 py-2 font-bold rounded">
                    Liste
                </button>
            </router-link>
            <router-link to="/data">
                <button class="bg-gray-500 hover:bg-gray-800 cursor-pointer text-white w-full py-2 my-2 py-2 font-bold rounded">
                    Nouvelle
                </button>
            </router-link>
            <router-link to="/bilan">
                <button class="bg-gray-500 hover:bg-gray-800 text-white cursor-pointer w-full py-2 my-2 py-2 font-bold rounded">
                    Bilan
                </button>
            </router-link>
            <button @click="deconnexion" class="bg-gray-500 hover:bg-gray-800 text-white cursor-pointer w-full py-2 px-7 font-bold rounded">
                Deconnexion
            </button>
        </nav>
      </div>
    </transition>
  </header>
</template>

<script setup>
import { ref } from 'vue'
import Swal from 'sweetalert2'
// import router from '@/router'
import { useRouter } from 'vue-router'

const router = useRouter()
const isOpen = ref(false)
const links = ['Accueil', 'À propos', 'Contact']

const deconnexion = () => {
  Swal.fire({
    html: `
      <div class="container">
        <h4 class="fw-light text-red-500">
          <i>Voulez vous deconnecter</i>
      </div>
    `,
    icon: 'info',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Confirmer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire('Succés', 'Deconnexion reussie!', 'success')
      router.push({ name: 'Login' })
    }
  })
}
</script>

<style scoped>
.icon_auto{
  margin-top: -30px;
}
/* Overlay fade */
.overlay-fade-enter-active,
.overlay-fade-leave-active {
  transition: opacity 0.3s ease;
}
.overlay-fade-enter-from,
.overlay-fade-leave-to {
  opacity: 0;
}

/* Slide in offcanvas */
.slide-in-enter-active,
.slide-in-leave-active {
  transition: transform 0.3s ease;
}
.slide-in-enter-from {
  transform: translateX(100%);
}
.slide-in-leave-to {
  transform: translateX(100%);
}
@media screen and (max-width: 350px) {
  .icon_auto{
    display: none;
  }
}
</style>

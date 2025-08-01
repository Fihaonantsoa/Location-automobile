<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-900">
    <div class="w-full max-w-md p-8 bg-slate-200 rounded-lg">
      <h2 class="text-2xl font-bold text-center text-gray-500 mb-6">Login</h2>

      <form @submit.prevent="handleLogin">
        <!-- Email -->
        <div class="mb-4">
          <label for="email" class="block text-gray-700 mb-1">Email</label>
          <input
            id="email"
            type="email"
            v-model="email"
            @input="validateField('email')"
            placeholder="exemple@mail.com"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2"
            :class="emailError ? 'border-red-500 focus:ring-red-400' : 'border-gray-300 focus:ring-blue-400'"
          />
          <p v-if="emailError" class="text-red-500 text-sm mt-1">{{ emailError }}</p>
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label for="password" class="block text-gray-700 mb-1">Mot de passe</label>
          <input
            id="password"
            type="password"
            v-model="password"
            @input="validateField('password')"
            placeholder="••••••••"
            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2"
            :class="passwordError ? 'border-red-500 focus:ring-red-400' : 'border-gray-300 focus:ring-blue-400'"
          />
          <p v-if="passwordError" class="text-red-500 text-sm mt-1">{{ passwordError }}</p>
        </div>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full bg-blue-500 text-white py-2 cursor-pointer rounded font-semibold hover:bg-blue-600 transition disabled:opacity-50"
          :disabled="!formIsValid"
        >
          Se connecter
        </button>
      </form>

      <p class="text-center text-sm text-gray-600 mt-4">
        Vous n'avez pas de compte ?
        <a href="#" class="text-blue-500 hover:underline">Créer un compte</a>
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import Swal from 'sweetalert2';
import { useRouter } from 'vue-router';

const router = useRouter()
const email = ref('');
const password = ref('');
const emailError = ref('');
const passwordError = ref('');

const validateField = (field) => {
  if (field === 'email') {
    if (!email.value) {
      emailError.value = 'L’email est requis.';
    } else if (!/^\S+@\S+\.\S+$/.test(email.value)) {
      emailError.value = 'Format d’email invalide.';
    } else {
      emailError.value = '';
    }
  }

  if (field === 'password') {
    if (!password.value) {
      passwordError.value = 'Le mot de passe est requis.';
    } else if (password.value.length < 6) {
      passwordError.value = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
      passwordError.value = '';
    }
  }
};

const formIsValid = computed(() => {
  return email.value && password.value && !emailError.value && !passwordError.value;
});

const handleLogin = () => {
  // Valide tous les champs
  validateField('email');
  validateField('password');

  if (!formIsValid.value) return;

  if (email.value === 'admin@example.com' && password.value === 'location2025') {
    Swal.fire({
      icon: 'success',
      title: 'Connexion réussie !',
      showConfirmButton: false,
      timer: 2000
    });
    router.push({ name: 'Home' });
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Erreur',
      text: 'Email ou mot de passe incorrect.',
    });
  }
};
</script>

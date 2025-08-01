<template>
  <Header></Header>
  <div class="grid grid-cols-1 md:grid-cols-6">
    <div class=""></div>
    <div class="md:col-span-4">
      <form
        @submit.prevent="saveData"
        class="max-w-xl mt-6 mx-auto bg-white p-6 rounded-md shadow-md"
      >
        <div class="bg-gray-500 w-full py-2 mb-6 rounded-xl text-center">
          <h2 class="text-2xl font-semibold text-white">
            Nouvelle Location
          </h2>
        </div>

        <div v-for="(field, key) in fields" :key="key" class="mb-4">
          <label
            :for="key"
            class="block text-gray-700 font-medium mb-1 text-sm"
          >
            {{ field.label }}
          </label>
          <input
            :type="field.type"
            :id="key"
            v-model="field.value"
            @input="validateField(key)"
            :placeholder="field.placeholder"
            :class="[
              'w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2',
              field.error
                ? 'border-red-500 focus:ring-red-400'
                : 'border-gray-300 focus:ring-blue-500'
            ]"
          />
          <p v-if="field.error" class="text-red-600 text-xs mt-1">
            {{ field.error }}
          </p>
        </div>

        <div class="text-end mt-6">
          <button
            type="submit"
            class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 font-bold disabled:opacity-50"
            :disabled="!formValid"
          >
            Ajouter
          </button>
          <router-link to="/Main">
            <button
              type="button"
              class="bg-gray-400 text-white px-4 py-2 rounded-md ml-3 hover:bg-gray-600 font-bold"
            >
              Annuler
            </button>
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import Header from "./Header.vue";
import { reactive, computed } from "vue";
import { useRouter } from "vue-router";
import Swal from "sweetalert2";

const router = useRouter();

const fields = reactive({
  numloc: {
    label: "Numéro de location",
    value: "",
    type: "text",
    placeholder: "Ex: LOC123",
    error: "",
  },
  nom_loc: {
    label: "Nom de location",
    value: "",
    type: "text",
    placeholder: "Ex: John Doe",
    error: "",
  },
  design_voiture: {
    label: "Désignation de véhicule",
    value: "",
    type: "text",
    placeholder: "Ex: Toyota Yaris",
    error: "",
  },
  nbr_jour: {
    label: "Nombre de jours",
    value: "",
    type: "number",
    placeholder: "Ex: 5",
    error: "",
  },
  taux_jour: {
    label: "Taux journalier",
    value: "",
    type: "number",
    placeholder: "Ex: 75",
    error: "",
  },
});

// Validation dynamique
const validateField = (key) => {
  const val = fields[key].value;

  if (!val || val.toString().trim() === "") {
    fields[key].error = "Ce champ est requis.";
  } else if (
    (key === "nbr_jour" || key === "taux_jour") &&
    (isNaN(val) || Number(val) <= 0)
  ) {
    fields[key].error = "Veuillez entrer une valeur numérique valide.";
  } else {
    fields[key].error = "";
  }
};

// Vérifie si le formulaire est valide
const formValid = computed(() => {
  return Object.values(fields).every(
    (field) => field.value && !field.error
  );
});

const saveData = () => {
  // Valide tous les champs avant envoi
  Object.keys(fields).forEach(validateField);

  if (!formValid.value) return;

  fetch("http://localhost/Location/backend/api/insert.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      numloc: fields.numloc.value,
      nom_loc: fields.nom_loc.value,
      design_voiture: fields.design_voiture.value,
      nbr_jour: fields.nbr_jour.value,
      taux_jour: fields.taux_jour.value,
    }),
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.indice !== 0) {
        Swal.fire({
          icon: "error",
          title: "Erreur",
          text: data.message || "Une erreur est survenue lors de l'ajout.",
        });
      } else {
        Swal.fire({
          icon: "success",
          title: "Succès",
          text: data.message,
          timer: 2000,
          showConfirmButton: false,
        });
        router.push({ name: "Main" });
      }
    })
    .catch((err) => {
      Swal.fire({
        icon: "error",
        title: "Erreur",
        text: err.message || "Une erreur est survenue lors de l'ajout.",
      });
    });
};
</script>

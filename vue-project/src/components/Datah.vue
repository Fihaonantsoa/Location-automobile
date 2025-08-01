<template>
  <Header></Header>
  <div class="grid grid-cols-1 md:grid-cols-6">
    <div class="">
    </div>
    <div class="md:col-span-4 left_">
      <div class="container">
          <div class="mt-15">
            <div class="card-body">
              <form @submit.prevent="saveData" class="max-w-xl mx-auto bg-white p-6 rounded-md shadow-md">
                <div class="bg-gray-500 w-full py-1 mb-3 rounded-xl">
                    <h2 class="text-2xl font-semibold mb-4 text-center text-white"><i>Nouvelle Location</i></h2>
                </div>
                <div class="form-floating mb-3">
                  <label for="numloc" class="block text-gray-700 font-medium mb-1 text-center text-sm">Numéro de location :</label>
                  <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Numéro de location" id="numloc" autofocus name="numloc" v-model="numloc" required>
                </div>
                <div class="form-floating mb-3">
                  <label for="nom_loc" class="block text-gray-700 font-medium mb-1 text-center text-sm">Nom de location :</label>
                  <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="nom de location" id="nom_loc" name="nom_loc" v-model="nom_loc" required>
                </div>
                <div class="form-floating mb-3">
                  <label for="design_voiture" class="block text-gray-700 font-medium mb-1 text-center text-sm">Designation de véhicule :</label>
                  <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 input" placeholder="designation de véhicule" id="design_voiture" name="design_voiture" v-model="design_voiture" required>
                </div>
                <div class="form-floating mb-3">
                  <label for="nbr_jour" class="block text-gray-700 font-medium mb-1 text-center text-sm">Nombre de jour :</label>
                  <input type="number" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 input" placeholder="Nombre de jour" id="nbr_jour" name="nbr_jour" v-model="nbr_jour" required>
                </div>
                <div class="form-floating mb-3">
                  <label for="taux_jour" class="block text-gray-700 font-medium mb-1 text-center text-sm">Taux journalier :</label>
                  <input type="number" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 input" placeholder="Taux journalier" id="taux_jour" name="taux_jour" v-model="taux_jour" required>
                </div>
                <div class="text-end mt-5">
                  <button class="font-bold bg-blue-400 hover:bg-blue-600 cursor-pointer px-4 py-2 rounded" type="submit">Ajouter</button>
                  <router-link to="/Main"><button type="button" class="font-bold bg-gray-400 hover:bg-gray-600 cursor-pointer px-4 py-2 rounded mx-3">Annuler</button></router-link>
                </div>
              </form>
            </div>
          </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import Header from './Header.vue';
  import { ref } from 'vue';
  import { useRouter } from "vue-router"
  import Swal from 'sweetalert2'

  const router = useRouter();

  const numloc = ref("")
  const nom_loc = ref("")
  const design_voiture = ref("")
  const nbr_jour = ref("")
  const taux_jour = ref("")
  const message = ref("")

  const saveData = () => {
    fetch("http://localhost/Location/backend/api/insert.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        }, 
        body: JSON.stringify({
          numloc: numloc.value,
          nom_loc: nom_loc.value,          
          design_voiture: design_voiture.value,
          nbr_jour: nbr_jour.value,
          taux_jour: taux_jour.value
        })
      })
      .then(res => res.json())
      .then(data => {
        if(data.indice !== 0) {
          Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: data.message || 'Une erreur est survenue lors de l\'ajout.',
          }) 
        } else {
          Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: data.message,
            timer: 2000,
            showConfirmButton: false
          })
          router.push({name: "Main"})
        }
      })
      .catch(err => {
        Swal.fire({
          icon: 'error',
          title: 'Erreur',
          text: err.message || 'Une erreur est survenue lors de l\'ajout.',
        }) 
      })
  }
  
</script>
  
<style>
.input{
  background: rgba(255, 255, 255, 0.821);
}
.input:focus{
  font-size: 1.1rem;
}
form{
  box-shadow: 0 0 10px gray;
}
</style>












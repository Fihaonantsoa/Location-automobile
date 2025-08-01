<template>
  <Header></Header>
  <div class="body">
    <div class="container">
      <h1 class="w-full text-center text-3xl text-slate-600 my-10 mb-10 font-bold mb-3"><i>Liste des locations</i></h1>
      <div class="mx-30">
        <table class="min-w-full border-collapse border border-gray-300">
          <thead class="">
            <tr class="bg-gray-100">
              <th class="border border-gray-300 px-4 py-2 text-center">Num</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Nom Location</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Design voiture</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Taux Journalier</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Nombre du jour</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Loyer total en Ar</th>
              <th class="border border-gray-300 px-4 py-2 text-center">Options</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="Location in Locations" :key="Location.numloc" class="text text-center">
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.numloc }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.nom_loc }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.design_voiture }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.taux_jour }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.nbr_jour }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">{{ Location.nbr_jour*Location.taux_jour }}</td>
              <td class="border border-gray-300 px-4 py-2 text-center">
                <button
                  class="bg-blue-400 font-bold text-white hover:bg-blue-600 px-4 py-2 rounded cursor-pointer"
                  style="margin-right: 2%"
                  @click="openFormUpdate(
                    Location.numloc,
                    Location.nom_loc,
                    Location.design_voiture,
                    Location.nbr_jour,
                    Location.taux_jour
                  )"
                >
                  Modifier
                </button>
                <button
                  class="bg-red-400 font-bold text-white hover:bg-red-600 px-4 py-2 rounded cursor-pointer"
                  style="margin-right: 2%"
                  @click="openFormDelete(
                    Location.numloc,
                    Location.nom_loc,
                    Location.design_voiture,
                    Location.nbr_jour,
                    Location.taux_jour
                  )"
                >
                  Supprimer
                </button>
              </td>
            </tr>
            <tr v-if="showNoData">
              <td colspan="6" class="text-center fw-bold" style="color: dimgrey">
                <i>Acunne données pour l'instant!</i>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import Header from './Header.vue'
import {ref, onMounted, defineEmits, reactive, computed} from 'vue'
import { useRouter } from 'vue-router'
import Swal from 'sweetalert2'

const router = useRouter()
const showDelete = ref(false)
const showUpdate = ref(false)
const showNoData = ref(false)

const Locations = ref({})
const recherche = ref('')

//Pour la suppression des données
const openFormDelete = async (numlocP,nom_locP,design_voitureP,nbr_jourP,taux_jourP) => {
  Swal.fire({
    html: `
      <div class="container">
        <h4 class="fw-light text-red-500">
          <i>Voulez vous vraimment annuler la Location!</i>
        </h4><br>
        <p style="font-size:0.9rem" class="text-center">
          ${ numlocP }, 
          ${ nom_locP }, 
          ${ design_voitureP }, 
          ${ taux_jourP }, 
          ${ nbr_jourP }, 
          ${ nbr_jourP*taux_jourP }
        </p><br>
        <i style="font-size: .8rem" class="text-red-500">cette action est irréversible!</i>
      </div>
    `,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Confirmer',
    cancelButtonText: 'Annuler'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch("http://localhost/vuejs/backend/api/delete.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        }, 
        body: JSON.stringify({
            numloc: numlocP
        })
        })
        .then(res => res.json())
        .then(data => {
          Swal.fire('Succés', data.message, 'success')
          chargerLocations()
        })
        .catch(err => {
            const value = "Erreur : " + err  
            Swal.fire('Erreur', value, 'error')
        })
    }
  })
}


//Pour la Modification des données

const openFormUpdate = async (numlocP,nom_locP,design_voitureP,nbr_jourP,taux_jourP) => {
  const { value: formValues } = await Swal.fire({
    title: '<span class="text-blue-500">Modification</span>',
    html: `
      <label style="font-size: .9rem"><i>Numero de location</i></label> <br>
      <input id="swal-input-num" class="swal2-input result" disabled value='${numlocP}' placeholder="Nom" /><br>

      <label style="font-size: .9rem"><i>Nom de location</i></label><br>
      <input id="swal-input-nom" class="swal2-input result" value='${nom_locP}' placeholder="Nom" /><br>

      <label style="font-size: .9rem"><i>Designation de voiture</i></label><br>
      <input id="swal-input-design" class="swal2-input result" value='${design_voitureP}' placeholder="Nom" /><br>

      <label style="font-size: .9rem"><i>Taux Journalier</i></label><br>
      <input id="swal-input-taux" class="swal2-input result" value='${taux_jourP}' placeholder="Nom" /><br>

      <label style="font-size: .9rem"><i>Nombre de jour</i></label><br>
      <input id="swal-input-nbr" class="swal2-input result" value='${nbr_jourP}' placeholder="Nom" /><br>
    `,
    focusConfirm: false,
    showCancelButton: true,
    confirmButtonText: 'Modifier',
    preConfirm: () => {
      const num = document.getElementById('swal-input-num').value;
      const nom = document.getElementById('swal-input-nom').value;
      const design = document.getElementById('swal-input-design').value;
      const nbr = document.getElementById('swal-input-nbr').value;
      const taux = document.getElementById('swal-input-taux').value;

      if (!num || !nom || !design || !nbr || !taux) {
        Swal.showValidationMessage('Veuillez remplir tous les champs');
        return false;
      }

      return { num, nom, design, nbr, taux};
    }
  });
  if (formValues) {
    fetch("http://localhost/vuejs/backend/api/update.php", {
      method: "POST",
      headers: {
          "Content-Type": "application/json"
      }, 
      body: JSON.stringify({
          numloc: formValues.num,
          nom_loc: formValues.nom,
          design_voiture: formValues.design,
          nbr_jour: formValues.nbr,
          taux_jour: formValues.taux,
      })
      })
      .then(res => res.json())
      .then(data => {
        Swal.fire('Succés', data.message, 'success')
        chargerLocations()
      })
      .catch(err => {
          const value = "Erreur : " + err  
          Swal.fire('Erreur', value, 'error')
      })
  }
}



const chargerLocations = async () => {
  const res = await fetch(`http://localhost/vuejs/backend/api/lister.php?q=${recherche.value}`)
  Locations.value = await res.json()
  if (Locations.value.length === 0) {
    showNoData.value = true
  } else {
    showNoData.value = false
  };
}
onMounted(chargerLocations)

</script>

<style scoped>

</style>

<template>
  <div>
    <Pie v-if="chartData" :data="chartData" :options="chartOptions" />
    <p v-else>Chargement des données...</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { Pie } from 'vue-chartjs';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  ArcElement
} from 'chart.js';

// On enregistre les composants nécessaires
ChartJS.register(Title, Tooltip, Legend, ArcElement);

// Références réactives
const chartData = ref(null);
const chartOptions = ref({
  responsive: true,
  plugins: {
    legend: {
      position: 'bottom'
    }
  }
});


// Fonction pour charger les données depuis l'API
const fetchPieData = async () => {
  try {
    const response = await axios.get('http://localhost/vuejs/backend/api/api.php');
    const data = response.data;

    chartData.value = {
      labels: ['Loyer Total en (Ar)', 'Loyer Min (Ar)', 'Loyer Max en (Ar)'],
      datasets: [
        {
          backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
          data: [data.loyer_total, data.loyer_min, data.loyer_max]
        }
      ]
    };
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error);
  }
};

onMounted(() => {
  fetchPieData();
});

</script>

<style scoped>

</style>
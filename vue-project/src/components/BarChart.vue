
<template>
  <div>
    <Bar v-if="chartData" :data="chartData" :options="chartOptions" />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { Bar } from 'vue-chartjs';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
} from 'chart.js';

// On enregistre les composants nécessaires
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale);

// Références réactives
const chartData = ref(null);
const chartOptions = ref({
  responsive: true,
  plugins: {
    legend: {
      display: false // On n'affiche pas la légende pour un histogramme simple
    },
    title: {
      display: true,
      text: 'Histogramme des Loyers'
    }
  },
  scales: {
    y: {
      beginAtZero: true
    }
  }
});

// Fonction pour charger les données depuis l'API
const fetchData = async () => {
  try {
    const response = await axios.get('http://localhost/vuejs/backend/api/api.php');
    const data = response.data;

    chartData.value = {
      labels: ['Loyer Total en Ar', 'Loyer Min en Ar', 'Loyer Max en Ar'],
      datasets: [
        {
          label: 'Montant du loyer en Ar',
          backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
          data: [data.loyer_total, data.loyer_min, data.loyer_max]
        }
      ]
    };
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error);
  }
};

// Charger automatiquement au montage du composant
onMounted(() => {
  fetchData();
});
</script>

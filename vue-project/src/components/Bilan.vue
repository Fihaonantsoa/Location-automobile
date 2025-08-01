<template>
    <Header></Header>
    <h1 class="text-center text-3xl px-4 text-slate-500 font-bold mt-15 mb-3">Bilan des Loyer</h1>
    <div class="container mx-auto px-4 h-full">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-1 flex justify-center items-center">
                <PieChart class="w-full" />
            </div>
            <div class="lg:col-span-2 h-full">
              <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <div class="">
                  <div class="rounded bg-slate-200 text-center py-3">
                    <span class="font-bold text-slate-700">Loyer Total</span> <br>
                    <div class="flex mt-2 justify-center items-center">
                      <div class="bg-pink-400 icon_loyer"></div>
                      <i> {{ donnees.loyer_total }} Ar</i>
                    </div>
                  </div>
                </div>
                <div class="">
                  <div class="rounded bg-slate-200 text-center py-3">
                    <span class="font-bold text-slate-700">Loyer Max</span> <br>
                    <div class="flex mt-2 justify-center items-center">
                      <div class="bg-yellow-400 icon_loyer"></div>
                      <i>{{ donnees.loyer_max }} Ar</i>
                    </div>
                  </div>
                </div>
                <div class="">
                  <div class="rounded bg-slate-200 text-center py-3">
                    <span class="font-bold text-slate-700">Loyer Min</span> <br>
                    <div class="flex mt-2 justify-center items-center">
                      <div class="bg-blue-400 icon_loyer"></div>
                      <i>{{ donnees.loyer_min }} Ar</i>
                    </div>
                  </div>
                </div>
              </div>
              <div class="h-50 items-center">
                <BarChart class="max-w-2xl mx-20"/>
              </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import Header from './Header.vue';
import PieChart from './PieChart.vue';
import BarChart from './BarChart.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const donnees = ref({
    loyer_total: '',
    loyer_max: '',
    loyer_min: ''
})

const getLoyer = async () => {
  try {
    const response = await axios.get('http://localhost/Location/backend/api/api.php');
    const data = response.data;

    donnees.value.loyer_total = data.loyer_total;
    donnees.value.loyer_max = data.loyer_max;
    donnees.value.loyer_min = data.loyer_min;
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error);
  }
}

onMounted(getLoyer)
</script>

<style>
h1.h1{
  text-shadow: 0 0 5px grey;
  z-index: 3;
  border-radius: 20px;
  padding: 20px;
  margin-left: 110px;
  color: dimgrey;
}
.bilan{
    text-align: center;
}
.bilan span{
    font-weight: bold;
}
div.icon_loyer{
  width: 20px;
  height: 20px;
  border-radius: 2px;
  margin-right: 15px;
}
</style>
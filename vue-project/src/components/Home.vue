<template>
    <Header></Header>
    <div class="grid grid-cols-1 md:grid-cols-2 h-full">
      <div class="bg-blue-0 flex justify-center items-center">
         <img src="../../public/location.jpg" alt="" class="rounded w-xs mt-2 bg-gray-500 filter grayscale hover:grayscale-0 transition">
      </div>
      <div class="">
        <div class="w-full h-full p-4">
          <h1 class="font-light text-2xl bg-slate-500 text-center py-4 rounded-xl text-white"><i>Location e-automobil</i></h1>
          <p class="font-light p-4 text-gray-900 text-lg">
            <i>Là où le confort rencontre la route, où chaque trajet devient une expérience inoubliable. <br><br>
            Décobruvrez notre large gamme de véhicules modernes, fiables et parfaitement entretenus, prêts à vous accompagner partout. <br><br>
            Que ce soit pour un week-end d’évasion, un voyage d’affaires ou une virée en famille, nous avons la voiture qu’il vous faut ! <br><br>
            Réservez en quelques clics, roulez en toute liberté !
            </i>Votre voyage commence ici... avec style et sérénité.
          </p>
        </div>
      </div>
      <div class="">
        <div class="">
          <p class="mb-10 w-full flex font-light text-3xl text-gray-500 justify-center items-center">A propos du location</p>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            <div class="h-20">
              <div class="bg-blue-200 rounded-xl w-full h-full flex justify-center items-center">
                <router-link to="/main"><button class="bg-slate-500 text-white font-semibold hover:bg-slate-700 px-4 py-2 rounded cursor-pointer">Liste des Données</button></router-link>
              </div>
            </div>
            <div class="h-20">
              <div class="bg-blue-200 rounded-xl w-full h-full flex justify-center items-center">
                <router-link to="/data"><button class="bg-slate-500 text-white font-semibold hover:bg-slate-700 px-4 py-2 rounded cursor-pointer">Nouvelle Location</button></router-link>
              </div>
            </div>
            <div class="h-20">
              <div class="bg-blue-200 rounded-xl w-full h-full flex justify-center items-center">
                <router-link to="/bilan"><button class="bg-slate-500 text-white font-semibold hover:bg-slate-700 px-4 py-2 rounded cursor-pointer">Bilan des Locations</button></router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="px-10">
        <div class="w-full mt-18 grid grid-cols-1 md:grid-cols-2 gap-5">
          <div class="px-4 py-2 flex justify-center items-center bg-blue-200 rounded">
            <img src="../../public/phone.png" alt="" class="icon_contact mx-3">
            Tel : +261 00 000 00
          </div>
          <div class="px-4 py-2 flex justify-center items-center  bg-blue-200 rounded">
            <img src="../../public/mail.png" alt="" class="icon_contact mx-3">
            e-automobil@auto.com
          </div>
          <div class="px-4 py-2 flex justify-center items-center  bg-blue-200 rounded">
            <img src="../../public/facebook.png" alt="" class="icon_contact mx-3">
            e-automobile Location
          </div>
          <div class="px-4 py-2 flex justify-center items-center  bg-blue-200 rounded">
            <img src="../../public/web.png" alt="" class="icon_contact mx-3">
            www.e-automobile.com
          </div>
        </div>
      </div>
    </div>
</template>

<script setup>
import Header from './Header.vue';
</script>

<style>
</style>
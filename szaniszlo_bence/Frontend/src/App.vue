<script>
import Customers from './components/Customers.vue';
import Jobs from './components/Jobs.vue';

  export default {
    data(){
      return{
        aktivLap: 'ugyfelek'
      }
    },
    components:{
      Customers,
      Jobs
    }
    
  }
</script>

<template>
    <div class="container" style="background-color: white;">
      <div class="row">
        <img src="D:\vueproba\vueproba\hatter.png" style="height: 300px;">
      </div>
      <div class="row d-flex">
          <nav class="navbar navbar-expand-lg bg-body-tertiary mx-2">
            <div class="container-fluid" style="background-color: cornsilk;">
              <a class="navbar-brand">Navbar</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse navbar-nav me-auto mb-2 mb-lg-0 justify-content-end" id="navbarSupportedContent" >
                
                    <a class="nav-link" href="#" @click.prevent="aktivLap = 'ugyfelek'">Ügyfelek</a>
                    <a class="nav-link" href="#" @click.prevent="aktivLap = 'jobs'">Munkak</a>
                  
            </div>
            </div>
          </nav>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <Customers v-if="aktivLap === 'ugyfelek'"></Customers>
        </div>
        <div class="col-lg-12">
          <Jobs v-if="aktivLap === 'jobs'"></Jobs>
        </div>
      </div>
    </div>
</template>

<style>
  .btn{
        background-color: chocolate;
        color: white;
        border: none
    };
</style>

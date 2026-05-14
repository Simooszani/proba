<script>
  export default {
    data(){
      return{
        newJob:{
          customer_id: "",
          type: "",
          quantity: 0
        },
        ugyfelek:[],
        tipus:[]
      }
    },
    methods:{
      ugyfelLeker(){
        fetch("http://localhost:8000/api/customers",{
          method: "GET",
          headers:{"Content-Type":"application/json","Accept":"application/json"},
        })
        .then(response => response.json())
        .then(data => this.ugyfelek = data)
      },
      munkaRogzit(){
        fetch("http://localhost:8000/api/jobs",{
          method: "POST",
          headers:{"Content-Type":"application/json","Accept":"application/json"},
        })
        .then(response => response.json())
        .then(data => alert(data.message))
      },
      tipuslLeker(){
        fetch("http://localhost:8000/api/jobs",{
          method: "GET",
          headers:{"Content-Type":"application/json","Accept":"application/json"},
        })
        .then(response => response.json())
        .then(data => this.tipus = data)
      },
    },
    mounted(){
      this.ugyfelLeker(),
      this.tipuslLeker()
    }
  }
</script>

<template>
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h4>Új munka</h4>
          <div class="mb-3">
            <label class="form-label">Név</label>
            <select v-model="newJob.customer_id">
              <option v-for="ugyfel in ugyfelek" :key="name">{{ ugyfel.name }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Gyümölcsfajta</label>
            <select  v-model="newJob.type">
              <option v-for="tipus in ugyfelek" :key="tipus"> {{ tipus.type }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Mennyiség</label>
            <input type="text" class="form-control" v-model="newJob.quantity">
          </div>
          <button type="submit" class="btn my-3" @click="ujUgyfelrogzit()">Hozzáadás</button>
        </div>
        <div class="col-lg-6">
          <h4>Munkák</h4>
        </div>
      </div>
    </div>
</template>

<style scoped></style>
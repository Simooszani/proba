<script>
  export default {
    data(){
      return{
        newCustomer:{
            name : "",
            phone_number : 0
        }
      }
    },
    methods:{
        ujUgyfelrogzit(){
            fetch("http://localhost:8000/api/customers",{
                method: "POST",
                headers:{"Content-Type":"application/json","Accept":"application/json"},
                body: JSON.stringify(this.newCustomer)
            })
            .then(response => response.json())
            .then(data => alert(data.message))
        }
    }
    
  }
</script>

<template>
    <div class="container" style="background-color: white;">
        <div class="row">
            <div class="col-lg">
                <h4>Ügyfelek</h4>

                    <div class="mb-3">
                        <label class="form-label">Név</label>
                        <input type="text" class="form-control" v-model="newCustomer.name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefonszám</label>
                        <input type="text" class="form-control" v-model="newCustomer.phone_number">
                    </div>
                    <button type="submit" class="btn my-3" @click="ujUgyfelrogzit()">Hozzáadás</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
</style>
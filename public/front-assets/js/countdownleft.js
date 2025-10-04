// my next birthday
const newDatel = new Date('10-05-2024 03:25:00').getTime()
const countdownl = setInterval(() =>{
  
const datel = new Date().getTime()
const diffl = newDatel - datel

const dayl = Math.floor(diffl % (1000 * 60 * 60 * 24 * (365.25 / 12)) / (1000 * 60 * 60 * 24))
const hourl =  Math.floor(diffl % (1000 * 60 * 60 * 24) / (1000 * 60 * 60))
const minutel = Math.floor((diffl % (1000 * 60 * 60)) / (1000 * 60))
const secondl = Math.floor((diffl % (1000 * 60)) / 1000)

 document.querySelector(".secondl").innerHTML = secondl < 10 ? '0' + secondl : secondl
 document.querySelector(".minutel").innerHTML = minutel < 10 ? '0' + minutel :minutel
 document.querySelector(".hourl").innerHTML = hourl < 10 ? '0' + hourl : hourl
 document.querySelector(".dayl").innerHTML = dayl < 10 ? '0' + dayl : dayl
 

if(diffl <= 0){
  clearInterval(countdownl)
        document.querySelector(".countdownl").innerHTML = 'Expired'
}

}, 1000)
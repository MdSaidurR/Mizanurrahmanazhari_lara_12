// my next birthday
const newDater = new Date('10-05-2024 03:25:00').getTime()
const countdownr = setInterval(() =>{
  
const dater = new Date().getTime()
const diffr = newDater - dater

const dayr = Math.floor(diffr % (1000 * 60 * 60 * 24 * (365.25 / 12)) / (1000 * 60 * 60 * 24))
const hourr =  Math.floor(diffr % (1000 * 60 * 60 * 24) / (1000 * 60 * 60))
const minuter = Math.floor((diffr % (1000 * 60 * 60)) / (1000 * 60))
const secondr = Math.floor((diffr % (1000 * 60)) / 1000)

 document.querySelector(".secondr").innerHTML = secondr < 10 ? '0' + secondr : secondr
 document.querySelector(".minuter").innerHTML = minuter < 10 ? '0' + minuter :minuter
 document.querySelector(".hourr").innerHTML = hourr < 10 ? '0' + hourr : hourr
 document.querySelector(".dayr").innerHTML = dayr < 10 ? '0' + dayr : dayr
 

if(diffr <= 0){
  clearInterval(countdownr)
        document.querySelector(".countdownr").innerHTML = 'Expired'
}

}, 1000)
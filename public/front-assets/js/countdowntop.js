// my next birthday
const newDate = new Date('10-05-2024 03:25:00').getTime()
const countdown = setInterval(() =>{
  
const date = new Date().getTime()
const diff = newDate - date

const days = Math.floor(diff % (1000 * 60 * 60 * 24 * (365.25 / 12)) / (1000 * 60 * 60 * 24))
const hours =  Math.floor(diff % (1000 * 60 * 60 * 24) / (1000 * 60 * 60))
const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))
const seconds = Math.floor((diff % (1000 * 60)) / 1000)

 document.querySelector(".seconds").innerHTML = seconds < 10 ? '0' + seconds : seconds
 document.querySelector(".minutes").innerHTML = minutes < 10 ? '0' + minutes :minutes
 document.querySelector(".hours").innerHTML = hours < 10 ? '0' + hours : hours
 document.querySelector(".days").innerHTML = days < 10 ? '0' + days : days
 

if(diff <= 0){
  clearInterval(countdown)
        document.querySelector(".countdown").innerHTML = 'Expired'
}

}, 1000)
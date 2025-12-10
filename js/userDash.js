document.addEventListener('DOMContentLoaded', function() {

  const button1 = document.getElementById('button1');
  const button2 = document.getElementById('button2');
  const button3 = document.getElementById('button3');

  const div1 = document.getElementById('div1');
  const div2 = document.getElementById('div2');
  const div3 = document.getElementById('div3');

  function hideAllDivs() {
      div1.classList.remove('active');
      div2.classList.remove('active');
      div3.classList.remove('active');
  }

  hideAllDivs();
  div1.classList.add('active');


  button1.addEventListener('click', function() {
      hideAllDivs();
      div1.classList.add('active');
      
  });

  button2.addEventListener('click', function() {
      hideAllDivs();
      div2.classList.add('active');

  });

  button3.addEventListener('click', function() {
      hideAllDivs();
      div3.classList.add('active');
  });

});
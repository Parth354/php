let current ='';
let operator ='';
let first ='';

const display = document.getElementById('display');
const buttons = document.querySelectorAll('button')

buttons.forEach(btn => {
    btn.addEventListener('click', () =>{
        if(btn.dataset.value) {
            current += btn.dataset.value;
            display.innerText = current;
        }
        if(btn.dataset.op) {
            first = current;
            operator = btn.dataset.op;
            current='';
        }
        if(btn.id === 'clear') {
            current = ''
            first = ''
            operator =''
            display.innerText =''
        }
    });
});

document.getElementById('cal-form').addEventListener('submit', (e) => {
    document.getElementById('number1').value = first;
    document.getElementById('number2').value = current;
    document.getElementById('operator').value = operator;
});
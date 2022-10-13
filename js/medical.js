const varicoseVeinObj = document.querySelectorAll('.varicoseVein button');
varicoseVeinObj.forEach((ele) => {
  ele.addEventListener('mouseover', (e) => {
    console.dir(e);
  });
});

const animationObj = document.querySelector('.varicoseVein img');
animationObj.addEventListener('click', () => confirm('https://my.spline.design/untitled-cde5ff20922e2e8e1cd076cee9830494/'));

const question = document.querySelectorAll('.selfDiagnosis button');
question.forEach((ele) => {
  ele.addEventListener('click', (e) => {
    alert('클릭 이벤트 준비 중.');
  });
});

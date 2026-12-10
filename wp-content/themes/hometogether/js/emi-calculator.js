/**
 * HomeTogether EMI Calculator
 * Client-side EMI computation for the /emi-calculator/ page.
 */
(function () {
  function fmt(n) {
    if (n === null || isNaN(n)) return "0";
    return Math.round(n).toLocaleString("en-IN");
  }
  function compute() {
    var loanEl = document.getElementById("htEmiLoan");
    var rateEl = document.getElementById("htEmiRate");
    var tenureEl = document.getElementById("htEmiTenure");
    var extraEl = document.getElementById("htEmiExtra");
    if (!loanEl) return;
    var principal = parseFloat(loanEl.value) || 0;
    var rate = parseFloat(rateEl.value) || 8.5;
    var tenure = parseInt(tenureEl.value, 10) || 20;
    var extra = parseFloat(extraEl.value) || 0;
    var r = rate / 1200;
    var n = tenure * 12;
    var emi = 0;
    if (principal > 0 && r > 0) {
      emi = (principal * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
    }
    var totalInterest = 0;
    var totalPayment = 0;
    if (emi > 0) {
      totalInterest = emi * n - principal;
      totalPayment = emi * n;
    }
    var effPrincipal = principal;
    var effEmi = emi;
    var effN = n;
    if (extra > 0 && principal - extra > 0) {
      var newPrincipal = principal - extra;
      var newN = Math.max(12, n - 12);
      var newR = r;
      var newEmi = (newPrincipal * newR * Math.pow(1 + newR, newN)) / (Math.pow(1 + newR, newN) - 1);
      if (newEmi > 0) {
        effEmi = newEmi;
        effN = newN;
        effPrincipal = newPrincipal;
        totalInterest = effEmi * effN - newPrincipal;
        totalPayment = effEmi * effN;
      }
    }
    var outEmi = document.getElementById("htEmiResultEmi");
    var outInterest = document.getElementById("htEmiResultInterest");
    var outTotal = document.getElementById("htEmiResultTotal");
    var outPrincipal = document.getElementById("htEmiResultPrincipal");
    if (outEmi) outEmi.textContent = "₹ " + fmt(effEmi) + " / month";
    if (outInterest) outInterest.textContent = "₹ " + fmt(totalInterest);
    if (outTotal) outTotal.textContent = "₹ " + fmt(totalPayment);
    if (outPrincipal) outPrincipal.textContent = "₹ " + fmt(effPrincipal);
  }
  function bind() {
    var els = document.querySelectorAll("#htEmiLoan, #htEmiRate, #htEmiTenure, #htEmiExtra");
    for (var i = 0; i < els.length; i++) {
      els[i].addEventListener("input", compute);
      els[i].addEventListener("change", compute);
    }
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bind);
  } else {
    bind();
  }
})();

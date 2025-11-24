function updateCartCount(count) {
    const el = document.getElementById('cart-count');
    if (!el) return;

    el.textContent = count;

    if (count > 0) {
        el.classList.add("show");
    } else {
        el.classList.remove("show");
    }
}

function addToCart(id, qty = 1) {

    qty = parseInt(qty) || 1;

    fetch(`/velocity/cart.php?action=add&id=${id}&qty=${qty}`, {
        credentials: "include",
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(r => r.json())
    .then(j => {
        updateCartCount(j.count);
        if (typeof showPopup === "function") showPopup("Produto adicionado ao carrinho!");
    })
    .catch(err => console.error("Erro no ADD:", err));
}

document.addEventListener("DOMContentLoaded", () => {
    fetch(`/velocity/cart.php?action=count`, {
        credentials: "include",
        headers: { "X-Requested-With": "XMLHttpRequest" }
    })
    .then(r => r.json())
    .then(j => updateCartCount(j.count))
    .catch(err => console.error("Erro COUNT:", err));
});
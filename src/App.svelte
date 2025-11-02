<script lang="ts">
    let count = $state(0)

    const increment = () => count++
    const decrement = () => count--
</script>

<div>
    <h1>count : {count}</h1>
    <button onclick={increment}>Increase</button>
    <button onclick={decrement}>Decrease</button>
</div>

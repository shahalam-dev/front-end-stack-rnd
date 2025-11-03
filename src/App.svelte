<script lang="ts">
    import Events from "./lib/components/Events.svelte";
    import Header from "./lib/components/Header.svelte";
    import Users from "./lib/components/Users.svelte";

    let count = $state(0)
    let doubled = $derived(count * 2)

    const increment = () => count++
    const decrement = () => count--
</script>

<div>
    <Header name="sharif" age={30}/>
    <h1>count : {count} doubled: {doubled}</h1>
    <button onclick={increment}>Increase</button>
    <button onclick={decrement}>Decrease</button>
    <Users />
    <Events />
</div>

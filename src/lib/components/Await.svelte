<script lang="ts">
  interface User {
      id: number;
      username: string;
      name: string;
      email: string;
    }

    let usersPromise: Promise<User[]> = fetch(`https://jsonplaceholder.typicode.com/users`)
      .then(data => data.json())
</script>

<br />
{#await  usersPromise}
    <p>Loading ...</p>
{:then users}
{#each users as user (user.id)}
    <p>name: {user.name}</p>
{/each}
{/await}
<br />

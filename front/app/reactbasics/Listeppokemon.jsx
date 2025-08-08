"use client";

import React, { useEffect, useState } from "react";

function Listeppokemon() {
  const [pokemonList, setPokemonList] = useState([]);
  const [offset, setOffset] = useState(0);
  const [hasMore, setHasMore] = useState(true); // S'il reste des pokémons à charger
  const LIMIT = 30; // commence par 30, puis +20 ensuite
  const [loading, setLoading] = useState(false);

  const fetchPokemonList = async (offset, limit) => {
    try {
      setLoading(true); // démarre le spinner
      const res = await fetch(
        `http://localhost:8080/pokemons/load-more?offset=${offset}&limit=${limit}`
      );
      const data = await res.json();

      if (!res.ok) throw new Error("Erreur lors du chargement");

      setPokemonList((prev) => [...prev, ...data.results]);

      if (data.count < limit) setHasMore(false);
    } catch (err) {
      console.error("Erreur:", err.message);
    } finally {
      setLoading(false); // stoppe le spinner
    }
  };

  // Chargement initial : 30 pokémon
  useEffect(() => {
    fetchPokemonList(0, LIMIT);
    setOffset(LIMIT);
  }, []);

  const handleLoadMore = () => {
    fetchPokemonList(offset, 20);
    setOffset((prev) => prev + 20);
  };

  return (
    <div className="pokemon-list-section">
      <h2>Pokémon List</h2>
      {loading && <div className="spinner">Chargement...</div>}

      <ul className="pokemon-list">
        {pokemonList.map((pokemon) => (
          <li key={pokemon.id} className="pokemon-item">
            <img src={pokemon.image} alt={pokemon.name} />
            <span>{pokemon.name.toUpperCase()}</span>
            <br />
            <span>Type: {pokemon.type}</span>
          </li>
        ))}
      </ul>

      {hasMore && (
        <button onClick={handleLoadMore} className="load-more-button">
          Load More Pokémon
        </button>
      )}
    </div>
  );
}

export default Listeppokemon;

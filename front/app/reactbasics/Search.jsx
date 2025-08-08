"use client";

import React, { useState, useEffectS } from "react";

function Search() {
  const [pokemonName, setPokemonName] = useState("");
  const [pokemon, setPokemon] = useState(null);
  const [error, setError] = useState("");

  const handleSearch = async () => {
    try {
      const url = `http://localhost:8080/pokemon/search?name=${pokemonName.toLowerCase()}`;
      const res = await fetch(url);

      if (!res.ok) {
        throw new Error("Pokémon not found");
      }

      const data = await res.json();
      setPokemon(data.pokemon);
      setError("");
    } catch (err) {
      setPokemon(null);
      setError(err.message);
    }
  };

  return (
    <div className="search-section">
      <label htmlFor="pokemonInput" className="search-label">
        NAME OF POKEMON
      </label>
      <div className="search-bar">
        <input
          type="text"
          id="pokemonInput"
          className="search-input"
          value={pokemonName}
          onChange={(e) => setPokemonName(e.target.value)}
          onKeyDown={(e) => e.key === "Enter" && handleSearch()}
        />
        <button className="search-button" onClick={handleSearch}>
          🔍
        </button>
      </div>

      {error && <div className="error-message">{error}</div>}

      {pokemon && (
        <div className="pokemon-card">
          {pokemon.imageUrl && (
            <img src={pokemon.imageUrl} alt={pokemon.name} />
          )}

          <h2>{pokemon.name.toUpperCase()}</h2>
          <p>Type: {pokemon.type}</p>
        </div>
      )}
    </div>
  );
}
export default Search;

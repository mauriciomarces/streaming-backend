// Inicialización de datos de catálogo en MongoDB
// Este archivo se ejecuta automáticamente en el contenedor de MongoDB

const CATALOG_DATA = [
  // PELÍCULAS
  { titulo:'Dune: Parte Dos', tipo:'pelicula', anio:2024, generos:['Ciencia Ficción','Aventura'], clasificacion:'PG-13', duracion_segundos:9840, duracion:'2h 46m', poster_color:'#b5860d', poster_inicial:'D2', calificacion:8.5, descripcion:'Paul Atreides se une a los Fremen para vengar a su familia.', imagen_url:'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/n9xhJsagYFg?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/dune2-link' },
  { titulo:'Oppenheimer', tipo:'pelicula', anio:2023, generos:['Drama','Historia'], clasificacion:'R', duracion_segundos:11100, duracion:'3h 4m', poster_color:'#8b2500', poster_inicial:'OP', calificacion:8.9, descripcion:'La historia del padre de la bomba atómica.', imagen_url:'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/uYPbbksJxIg?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/oppenheimer-link' },
  { titulo:'Barbie', tipo:'pelicula', anio:2023, generos:['Comedia','Fantasía'], clasificacion:'PG-13', duracion_segundos:6840, duracion:'1h 54m', poster_color:'#e91e8c', poster_inicial:'BA', calificacion:7.0, descripcion:'Barbie sale del mundo perfecto de Barbilandia.', imagen_url:'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/mDOl4F8zIl0?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/barbie-link' },
  { titulo:'Inception', tipo:'pelicula', anio:2010, generos:['Ciencia Ficción','Acción'], clasificacion:'PG-13', duracion_segundos:8880, duracion:'2h 28m', poster_color:'#2d3561', poster_inicial:'IC', calificacion:8.8, descripcion:'Un ladrón roba secretos del subconsciente durante sueños compartidos.', imagen_url:'https://images.unsplash.com/photo-1551516674-5f8bb4df88d6?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/YoHD_XwIlNw?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/inception-link' },
  
  // SERIES
  { titulo:'Breaking Bad', tipo:'serie', anio:2008, generos:['Drama','Crimen'], clasificacion:'TV-MA', duracion_segundos:2700, duracion:'5 temporadas', poster_color:'#1a3300', poster_inicial:'BB', calificacion:9.5, temporadas:5, descripcion:'Un profesor de química transforma su vida al adentrarse en el mundo de las drogas.', imagen_url:'https://images.unsplash.com/photo-1512070679280-08b01395ff8f?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/HhesaQXLuRY?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/breakingbad-link' },
  { titulo:'Stranger Things', tipo:'serie', anio:2016, generos:['Terror','Ciencia Ficción'], clasificacion:'TV-14', duracion_segundos:3000, duracion:'4 temporadas', poster_color:'#0a0a2e', poster_inicial:'ST', calificacion:8.7, temporadas:4, descripcion:'Un grupo de amigos descubre fenómenos sobrenaturales en Hawkins, Indiana.', imagen_url:'https://images.unsplash.com/photo-1535395891011-c1e440f841a8?w=500&auto=format&fit=crop&q=80', trailer_url:'https://www.youtube.com/embed/XWxyRHcChV0?autoplay=1&controls=1', drive_link:'https://drive.google.com/file/d/strangerthings-link' }
];

db = db.getSiblingDB('ContenidoDB');

// Eliminar colección existente si existe
db.Contenido.deleteMany({});

// Insertar datos
db.Contenido.insertMany(CATALOG_DATA);

console.log('✅ Catálogo inicializado correctamente en MongoDB');

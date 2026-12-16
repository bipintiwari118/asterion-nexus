
import { useEffect, useState } from 'react'
import './App.css'

function App() {
  const [apiData, setApiData] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    fetch(`${import.meta.env.VITE_API_BASE_URL}/health`)
      .then((response) => {
        if (!response.ok) {
          throw new Error('API request failed')
        }

        return response.json()
      })
      .then((data) => {
        setApiData(data)
      })
      .catch((err) => {
        setError(err.message)
      })
      .finally(() => {
        setLoading(false)
      })
  }, [])

  return (
    <div className="app">
      <h1>Asterion Nexus</h1>
      <p>Engineering Knowledge Management System</p>

      <div className="api-card">
        <h2>Backend API Connection</h2>

        {loading && <p>Connecting to Laravel...</p>}

        {error && (
          <p className="error">Connection Error: {error}</p>
        )}

        {apiData && (
          <div className="success">
            <h3>Connected Successfully!</h3>
            <p>{apiData.message}</p>
            <p>Application: {apiData.application}</p>
            <p>Version: {apiData.version}</p>
          </div>
        )}
      </div>
    </div>
  )
}

export default App
